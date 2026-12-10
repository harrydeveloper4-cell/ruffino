<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use PaypalServerSdkLib\Authentication\ClientCredentialsAuthCredentialsBuilder;
use PaypalServerSdkLib\Environment;
use PaypalServerSdkLib\Models\AmountWithBreakdown;
use PaypalServerSdkLib\Models\OrderApplicationContext;
use PaypalServerSdkLib\Models\OrderRequest;
use PaypalServerSdkLib\Models\PurchaseUnitRequest;
use PaypalServerSdkLib\PaypalServerSdkClient;
use PaypalServerSdkLib\PaypalServerSdkClientBuilder;
use Stripe\Checkout\Session as StripeCheckoutSession;
use Stripe\Stripe;
use Throwable;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart', compact('cart'));
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        // Labour amount the product offers (null when the product has no labour charges).
        $availableLabour = ($product->labour_charges !== null && $product->labour_charges !== '')
            ? (float) $product->labour_charges
            : null;

        // Labour can only be attached when the product actually offers it.
        $hasLabor = $request->has('has_labor') && $availableLabour !== null;
        $labourCharges = $hasLabor ? $availableLabour : null;
        $cartKey = $id . '_' . ($hasLabor ? 'labor' : 'nolabor');

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity']++;
        } else {
            $cart[$cartKey] = [
                "product_id" => $product->id,
                "title" => $product->title,
                "price" => $product->price,
                "image" => $product->image,
                "has_labor" => $hasLabor,
                "labour_charges" => $labourCharges,
                "available_labour_charges" => $availableLabour,
                "quantity" => 1,
                "addons" => $product->addons
            ];
        }

        session()->put('cart', $cart);
        return redirect()->route('cart')->with('success', 'Product added to cart successfully!');
    }

    public function remove(Request $request)
    {
        if ($request->id) {
            $cart = session()->get('cart', []);
            if (isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
        }
        return redirect()->back()->with('success', 'Product removed successfully');
    }

    public function update(Request $request)
    {
        $cart = session()->get('cart', []);
        $id = $request->input('id');

        if (! $id || ! isset($cart[$id])) {
            return redirect()->back()->with('error', 'Failed to update cart');
        }

        if ($request->filled('quantity')) {
            $cart[$id]['quantity'] = max(1, (int) $request->input('quantity'));
        }

        // Labour toggle: turning it off drops the labour amount from the cart total.
        if ($request->has('has_labor')) {
            $available = $cart[$id]['available_labour_charges'] ?? null;
            $wantsLabour = (bool) $request->input('has_labor');

            if ($wantsLabour && $available !== null) {
                $cart[$id]['has_labor'] = true;
                $cart[$id]['labour_charges'] = (float) $available;
            } else {
                $cart[$id]['has_labor'] = false;
                $cart[$id]['labour_charges'] = null;
            }
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Cart updated successfully');
    }

    /**
     * Create the order, then send the buyer to the selected payment gateway.
     */
    public function checkoutStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'address' => 'required|string',
            'merchant_type' => 'required|in:stripe,paypal',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty!');
        }

        [$total, $lineItems] = $this->summarizeCart($cart);

        $order = Order::create([
            'user_id' => auth()->id(),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'total_amount' => $total,
            'status' => 'pending',
            'merchant_type' => $validated['merchant_type'],
            'payment_status' => 'pending',
        ]);

        foreach ($cart as $item) {
            $labour = (float) ($item['labour_charges'] ?? 0);
            $order->items()->create([
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'labour_charges' => $labour,
                'total_amount' => ((float) $item['price'] + $labour) * $item['quantity'],
            ]);
        }

        try {
            $paymentUrl = $validated['merchant_type'] === 'stripe'
                ? $this->createStripeSession($order, $lineItems)
                : $this->createPaypalOrder($order);
        } catch (Throwable $e) {
            $order->update(['payment_status' => 'failed']);

            return back()->withInput()->with('error', 'Payment could not be started: '.$e->getMessage());
        }

        return redirect()->away($paymentUrl);
    }

    /**
     * Handle the redirect back from Stripe after a successful checkout.
     */
    public function stripeSuccess(Request $request, Order $order): RedirectResponse
    {
        $sessionId = $request->query('session_id');

        if (! $sessionId) {
            return redirect()->route('cart')->with('error', 'Stripe did not return a session reference.');
        }

        try {
            Stripe::setApiKey(config('services.stripe.secret'));
            $session = StripeCheckoutSession::retrieve($sessionId);
        } catch (Throwable $e) {
            return redirect()->route('cart')->with('error', 'Stripe payment could not be verified: '.$e->getMessage());
        }

        if ($session->payment_status !== 'paid') {
            $order->update(['payment_status' => 'failed']);

            return redirect()->route('cart')->with('error', 'Stripe payment was not completed.');
        }

        $this->markOrderPaid($order, (string) ($session->payment_intent ?: $session->id));

        return redirect()->route('order-success')->with('success', 'Payment received. Your order #'.$order->id.' is confirmed.');
    }

    /**
     * Handle the redirect back from PayPal, capturing the approved order.
     */
    public function paypalReturn(Request $request, Order $order): RedirectResponse
    {
        $paypalOrderId = $request->query('token');

        if (! $paypalOrderId) {
            return redirect()->route('cart')->with('error', 'PayPal did not return an order reference.');
        }

        try {
            $result = $this->paypalClient()
                ->getOrdersController()
                ->captureOrder(['id' => $paypalOrderId, 'body' => (object) []])
                ->getResult();
        } catch (Throwable $e) {
            $order->update(['payment_status' => 'failed']);

            return redirect()->route('cart')->with('error', 'PayPal payment failed: '.$e->getMessage());
        }

        if ($result->getStatus() !== 'COMPLETED') {
            $order->update(['payment_status' => 'failed']);

            return redirect()->route('cart')->with('error', 'PayPal payment was not completed.');
        }

        $this->markOrderPaid($order, $paypalOrderId);

        return redirect()->route('order-success')->with('success', 'Payment received. Your order #'.$order->id.' is confirmed.');
    }

    /**
     * Handle the cancel redirect from either gateway.
     */
    public function paymentCancelled(Request $request, Order $order): RedirectResponse
    {
        if ($order->payment_status !== 'paid') {
            $order->update(['payment_status' => 'cancelled']);
        }

        return redirect()->route('cart')->with('error', 'Payment was cancelled. Your order is not confirmed.');
    }

    /**
     * Build the order total plus the Stripe line items from the cart.
     *
     * @param  array<string, array<string, mixed>>  $cart
     * @return array{0: float, 1: array<int, array<string, mixed>>}
     */
    private function summarizeCart(array $cart): array
    {
        $total = 0.0;
        $lineItems = [];

        foreach ($cart as $item) {
            $labour = (float) ($item['labour_charges'] ?? 0);
            $unitAmount = (float) $item['price'] + $labour;

            $total += $unitAmount * $item['quantity'];

            $lineItems[] = [
                'quantity' => $item['quantity'],
                'price_data' => [
                    'currency' => config('services.stripe.currency'),
                    'unit_amount' => (int) round($unitAmount * 100),
                    'product_data' => [
                        'name' => $item['title'].($labour > 0 ? ' (incl. labour)' : ''),
                    ],
                ],
            ];
        }

        return [$total, $lineItems];
    }

    /**
     * Create a Stripe Checkout session and return its hosted payment url.
     *
     * @param  array<int, array<string, mixed>>  $lineItems
     */
    private function createStripeSession(Order $order, array $lineItems): string
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $session = StripeCheckoutSession::create([
            'mode' => 'payment',
            'client_reference_id' => (string) $order->id,
            'line_items' => $lineItems,
            'success_url' => route('checkout.stripe-success', $order->id).'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('checkout.stripe-cancel', $order->id),
        ]);

        $order->update(['transaction_id' => $session->id]);

        return $session->url;
    }

    /**
     * Create a PayPal order and return the payer approval url.
     */
    private function createPaypalOrder(Order $order): string
    {
        $context = new OrderApplicationContext();
        $context->setBrandName(config('app.name'));
        $context->setUserAction('PAY_NOW');
        $context->setReturnUrl(route('checkout.paypal-return', $order->id));
        $context->setCancelUrl(route('checkout.paypal-cancel', $order->id));

        $orderRequest = new OrderRequest('CAPTURE', [
            new PurchaseUnitRequest(
                new AmountWithBreakdown(
                    config('services.paypal.currency'),
                    number_format((float) $order->total_amount, 2, '.', '')
                )
            ),
        ]);
        $orderRequest->setApplicationContext($context);

        $paypalOrder = $this->paypalClient()
            ->getOrdersController()
            ->createOrder(['body' => $orderRequest])
            ->getResult();

        $order->update(['transaction_id' => $paypalOrder->getId()]);

        foreach ($paypalOrder->getLinks() ?? [] as $link) {
            if ($link->getRel() === 'approve') {
                return $link->getHref();
            }
        }

        throw new \RuntimeException('PayPal did not return an approval link.');
    }

    /**
     * Build a PayPal API client for the configured environment.
     */
    private function paypalClient(): PaypalServerSdkClient
    {
        return PaypalServerSdkClientBuilder::init()
            ->environment(config('services.paypal.mode') === 'live' ? Environment::PRODUCTION : Environment::SANDBOX)
            ->clientCredentialsAuthCredentials(
                ClientCredentialsAuthCredentialsBuilder::init(
                    (string) config('services.paypal.client_id'),
                    (string) config('services.paypal.client_secret')
                )
            )
            ->build();
    }

    /**
     * Mark the order as paid and clear the cart.
     */
    private function markOrderPaid(Order $order, string $transactionId): void
    {
        if ($order->payment_status === 'paid') {
            return;
        }

        $order->update([
            'payment_status' => 'paid',
            'transaction_id' => $transactionId,
            'status' => 'paid',
        ]);

        session()->forget('cart');
    }
}
