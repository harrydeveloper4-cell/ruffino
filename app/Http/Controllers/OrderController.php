<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\View\View;
use App\Models\ClassBooking;
use App\Models\Order;
use App\Models\PoolClass;
use App\Notifications\ClassEnrollmentConfirmed;
use App\Notifications\NewClassEnrollment;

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
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with('items.product')->latest()->get();

        return view('admin.orders.index', compact('orders'));
    }

    public function classBooking(Request $request, string $id): View|RedirectResponse
    {
        $class = $this->resolveClass($id);

        if (! $class) {
            return redirect()->route('classes')->with('error', 'This class is no longer available for booking.');
        }

        if ((int) $class->available_seats <= 0) {
            return redirect()->route('classes')->with('error', 'This class is fully booked.');
        }
        
        if(ClassBooking::where('class_id', $class->id)->where('user_id', auth()->user()->id)->first())
        {
            return redirect()->route('classes')->with('error', 'You have already enroll in this class');
        }
        
        if(!(PoolClass::where('class_id', $class->id)->where('status', 'scheduled')->first()))
        {
            return redirect()->route('classes')->with('error', 'This Class is Not Scheduled');
        }

        return view('class-booking', [
            'class' => $class,
            'encryptedId' => $id,
            'credits' => (int) $request->user()->credits,
        ]);
    }

    public function submitClassBooking(Request $request): RedirectResponse
    {
        $user = $request->user();
        $useCredit = (int) $user->credits >= 1;

        $validated = $request->validate([
            'class_id' => ['required', 'string'],
            'preferred_contact' => ['required', 'in:phone,email'],
            'merchant_type' => [$useCredit ? 'nullable' : 'required', 'in:stripe,paypal'],
        ]);

        $class = $this->resolveClass($validated['class_id']);

        if (! $class) {
            return redirect()->route('classes')->with('error', 'This class is no longer available for booking.');
        }

        if ((int) $class->available_seats <= 0) {
            return redirect()->route('classes')->with('error', 'This class is fully booked.');
        }

        $booking = ClassBooking::create([
            'user_id' => $user->id,
            'class_id' => $class->id,
            'preferred_contact' => $validated['preferred_contact'],
            'merchant_type' => $useCredit ? 'credit' : $validated['merchant_type'],
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);

        // A credit skips the gateway entirely: deduct 1 credit and confirm the seat.
        if ($useCredit) {
            $user->decrement('credits');
            $this->markBookingPaid($booking, 'CREDIT-'.$booking->id);

            return redirect()->route('student.my-classes')
                ->with('success', 'Booking confirmed using 1 class credit. Your credit balance is now '.$user->fresh()->credits.'.');
        }

        try {
            $paymentUrl = $validated['merchant_type'] === 'stripe'
                ? $this->createStripeSession($booking, $class)
                : $this->createPaypalOrder($booking, $class);
        } catch (Throwable $e) {
            $booking->update(['payment_status' => 'failed']);

            return back()->withInput()->with('error', 'Payment could not be started: '.$e->getMessage());
        }

        return redirect()->away($paymentUrl);
    }

    /**
     * Handle the redirect back from Stripe after a successful checkout.
     */
    public function stripeSuccess(Request $request, string $id): RedirectResponse
    {
        $booking = $this->findBooking($request, $id);

        if (! $booking) {
            return redirect()->route('classes')->with('error', 'Booking not found.');
        }

        $sessionId = $request->query('session_id');

        if (! $sessionId) {
            return redirect()->route('classes')->with('error', 'Stripe did not return a session reference.');
        }

        try {
            Stripe::setApiKey(config('services.stripe.secret'));
            $session = StripeCheckoutSession::retrieve($sessionId);
        } catch (Throwable $e) {
            return redirect()->route('classes')->with('error', 'Stripe payment could not be verified: '.$e->getMessage());
        }

        if ($session->payment_status !== 'paid') {
            $booking->update(['payment_status' => 'failed']);

            return redirect()->route('classes')->with('error', 'Stripe payment was not completed.');
        }

        $this->markBookingPaid($booking, (string) ($session->payment_intent ?: $session->id));

        return redirect()->route('student.my-classes')->with('success', 'Payment received. Your class seat is confirmed.');
    }

    /**
     * Handle the redirect back from PayPal, capturing the approved order.
     */
    public function paypalReturn(Request $request, string $id): RedirectResponse
    {
        $booking = $this->findBooking($request, $id);

        if (! $booking) {
            return redirect()->route('classes')->with('error', 'Booking not found.');
        }

        $orderId = $request->query('token');

        if (! $orderId) {
            return redirect()->route('classes')->with('error', 'PayPal did not return an order reference.');
        }

        try {
            $result = $this->paypalClient()
                ->getOrdersController()
                ->captureOrder(['id' => $orderId, 'body' => (object) []])
                ->getResult();
        } catch (Throwable $e) {
            $booking->update(['payment_status' => 'failed']);

            return redirect()->route('classes')->with('error', 'PayPal payment failed: '.$e->getMessage());
        }

        if ($result->getStatus() !== 'COMPLETED') {
            $booking->update(['payment_status' => 'failed']);

            return redirect()->route('classes')->with('error', 'PayPal payment was not completed.');
        }

        $this->markBookingPaid($booking, $orderId);

        return redirect()->route('student.my-classes')->with('success', 'Payment received. Your class seat is confirmed.');
    }

    /**
     * Handle the cancel redirect from either gateway.
     */
    public function paymentCancelled(Request $request, string $id): RedirectResponse
    {
        $booking = $this->findBooking($request, $id);

        if ($booking && $booking->payment_status !== 'paid') {
            $booking->update(['payment_status' => 'cancelled']);
        }

        return redirect()->route('classes')->with('error', 'Payment was cancelled. Your seat is not reserved.');
    }

    /**
     * Decrypt an encrypted class id and load the class it points at.
     */
    private function resolveClass(string $encryptedId): ?PoolClass
    {
        try {
            $classId = Crypt::decrypt($encryptedId);
        } catch (Throwable $e) {
            return null;
        }

        return PoolClass::find($classId);
    }

    /**
     * Load a booking belonging to the signed-in student.
     */
    private function findBooking(Request $request, string $id): ?ClassBooking
    {
        return ClassBooking::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();
    }

    /**
     * Create a Stripe Checkout session and return its hosted payment url.
     */
    private function createStripeSession(ClassBooking $booking, PoolClass $class): string
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $session = StripeCheckoutSession::create([
            'mode' => 'payment',
            'client_reference_id' => (string) $booking->id,
            'line_items' => [[
                'quantity' => 1,
                'price_data' => [
                    'currency' => config('services.stripe.currency'),
                    'unit_amount' => (int) round(((float) $class->price) * 100),
                    'product_data' => ['name' => $class->title],
                ],
            ]],
            'success_url' => route('student.class-booking.stripe-success', $booking->id).'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('student.class-booking.stripe-cancel', $booking->id),
        ]);

        $booking->update(['transaction_id' => $session->id]);

        return $session->url;
    }

    /**
     * Create a PayPal order and return the payer approval url.
     */
    private function createPaypalOrder(ClassBooking $booking, PoolClass $class): string
    {
        $context = new OrderApplicationContext();
        $context->setBrandName(config('app.name'));
        $context->setUserAction('PAY_NOW');
        $context->setReturnUrl(route('student.class-booking.paypal-return', $booking->id));
        $context->setCancelUrl(route('student.class-booking.paypal-cancel', $booking->id));

        $orderRequest = new OrderRequest('CAPTURE', [
            new PurchaseUnitRequest(
                new AmountWithBreakdown(
                    config('services.paypal.currency'),
                    number_format((float) $class->price, 2, '.', '')
                )
            ),
        ]);
        $orderRequest->setApplicationContext($context);

        $order = $this->paypalClient()
            ->getOrdersController()
            ->createOrder(['body' => $orderRequest])
            ->getResult();

        $booking->update(['transaction_id' => $order->getId()]);

        foreach ($order->getLinks() ?? [] as $link) {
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
     * Mark the booking as paid and free up one seat.
     */
    private function markBookingPaid(ClassBooking $booking, string $transactionId): void
    {
        if ($booking->payment_status === 'paid') {
            return;
        }

        $booking->update([
            'payment_status' => 'paid',
            'transaction_id' => $transactionId,
            'status' => 'confirmed',
        ]);

        $class = $booking->poolClass;

        if ($class && (int) $class->available_seats > 0) {
            $class->decrement('available_seats');
        }

        $this->notifyEnrollment($booking);
    }

    /**
     * Email the student and the assigned instructor that a seat was booked.
     */
    private function notifyEnrollment(ClassBooking $booking): void
    {
        $booking->loadMissing('user', 'poolClass.instructor');

        if ($booking->user) {
            $booking->user->notify(new ClassEnrollmentConfirmed($booking));
        }

        if ($booking->poolClass?->instructor) {
            $booking->poolClass->instructor->notify(new NewClassEnrollment($booking));
        }
    }
}
