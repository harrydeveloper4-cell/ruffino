<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\PoolClass;
use App\Models\Service;
use App\Models\Category;
use App\Models\RequestService;
use App\Models\Specialization;
use App\Models\News;
use App\Notifications\ServiceRequestStatusUpdated;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Crypt;

class IndexController extends Controller
{
    
    public function index()
    {
        $nextClass = PoolClass::where('date', '>=', date('Y-m-d'))->where('status', 'scheduled')->first();
        return view('index', compact('nextClass'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function cart()
    {
        return view('cart');
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        return view('checkout', compact('cart'));
    }

    public function classes()
    {
        $classes = PoolClass::where('date', '>=', date('Y-m-d'))->where('status', 'scheduled')->get();
        return view('classes', compact('classes'));
    }

    public function news()
    {
        $news = News::latest()->get();
        return view('news', compact('news'));
    }

    public function orderSuccess()
    {
        return view('order-success');
    }

    public function requestService()
    {
        return view('request-service');
    }

    public function submitRequest(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'selected_service' => ['required', 'string', 'exists:services,title'],
            'first_name' => ['required', 'string', 'max:120'],
            'last_name' => ['required', 'string', 'max:120'],
            'work_email' => ['required', 'email', 'max:255'],
            'phone_number' => ['required', 'string', 'max:50'],
            'requirements' => ['required', 'string', 'max:10000'],
        ]);

        $service = Service::where('title', $validated['selected_service'])->firstOrFail();
        $serviceRequest = $service->requests()->create([
            'name' => trim($validated['first_name'].' '.$validated['last_name']),
            'phone' => $validated['phone_number'],
            'email' => $validated['work_email'],
            'address' => $validated['requirements'],
        ]);

        Notification::route('mail', $serviceRequest->email)->notify(
            new ServiceRequestStatusUpdated($serviceRequest->load('service'), 'We have received your request and will update you when its status changes.')
        );

        return redirect()->route('service-success');
    }

    public function serviceSuccess()
    {
        return view('service-success');
    }

    public function services()
    {
        return view('services');
    }

    public function shopDetail($slug)
    {
        try {
            $product = Product::with(['category', 'images'])->whereSlug($slug)->firstOrFail();

            return view('shop-detail', compact('product'));

        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            // Handle invalid or tampered URLs gracefully
            return redirect()->back()->with('error', 'Invalid product link.');
        }
            
    }

    public function shop()
    {
        $products = Product::all();
        $categories = Category::all();
        return view('shop', compact('products', 'categories'));
    }

    public function specialization()
    {
        $specializations = Specialization::all();
        return view('specialization', compact('specializations'));
    }

}
