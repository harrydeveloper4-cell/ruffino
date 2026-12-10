<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SiteManagement;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InstructorPathwayController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\SpecializationNews;
use App\Http\Controllers\ConfigController;
use App\Http\Controllers\ClassRoomController;

use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Cache Clear Route
|--------------------------------------------------------------------------
*/
Route::get('/clear-cache', function() {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('route:clear');
    return "<h1>All Laravel Caches Cleared Successfully!</h1>";
});

Route::get('/run-migrate', function () {
    Artisan::call('migrate', ['--force' => true]);
    return '<pre>' . Artisan::output() . '</pre>';
});

/*
|--------------------------------------------------------------------------
| Public Routes (Visitor/Guest)
|--------------------------------------------------------------------------
*/
Route::get('/', [IndexController::class, 'index'])->name('index');
Route::get('/about', [IndexController::class, 'about'])->name('about');
Route::get('/services', [IndexController::class, 'services'])->name('services');
Route::get('/specialization', [IndexController::class, 'specialization'])->name('specialization');
Route::get('/news', [IndexController::class, 'news'])->name('news');
Route::get('/contact', [IndexController::class, 'contact'])->name('contact');

// Public Shop & Product Routes
Route::get('/shop', [IndexController::class, 'shop'])->name('shop');
Route::get('/shop/{id}', [IndexController::class, 'shopDetail'])->name('shop-detail');
Route::get('/cart', [IndexController::class, 'cart'])->name('cart');
Route::get('/checkout', [IndexController::class, 'checkout'])->name('checkout');
Route::get('/order-success', [IndexController::class, 'orderSuccess'])->name('order-success');

// Public Classes & Services Request
Route::get('/classes', [IndexController::class, 'classes'])->name('classes');
Route::get('/request-service', [IndexController::class, 'requestService'])->name('request-service');
Route::post('/request-service', [IndexController::class, 'submitRequest'])->name('submit-service-request');
Route::get('/service-success', [IndexController::class, 'serviceSuccess'])->name('service-success');

Route::post('/newsletter-submit', [SiteManagement::class, 'newsletterSubmit'])->name('newsletter-submit');
Route::post('/inquiry-submit', [SiteManagement::class, 'inquirySubmit'])->name('inquiry-submit');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Dynamic Dashboard Redirection
    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isInstructor()) {
            return redirect()->route('instructor.dashboard');
        } elseif ($user->isStudent()) {
            return redirect()->route('student.dashboard');
        } elseif ($user->iscustomer()) {
            return redirect()->route('customer.dashboard');
        }
    })->middleware(['verified'])->name('dashboard');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::post('/checkout', [CartController::class, 'checkoutStore'])->name('checkout.store');

    // Shop Checkout Payment Gateway Callbacks
    Route::get('/checkout/{order}/stripe/success', [CartController::class, 'stripeSuccess'])->name('checkout.stripe-success');
    Route::get('/checkout/{order}/stripe/cancel', [CartController::class, 'paymentCancelled'])->name('checkout.stripe-cancel');
    Route::get('/checkout/{order}/paypal/return', [CartController::class, 'paypalReturn'])->name('checkout.paypal-return');
    Route::get('/checkout/{order}/paypal/cancel', [CartController::class, 'paymentCancelled'])->name('checkout.paypal-cancel');

    Route::get('/classes/{poolClass}/join', [ClassRoomController::class, 'join'])->name('classes.join');
    /*
    |--------------------------------------------------------------------------
    | Admin Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:admin'])->prefix('admin')->as('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

        // Users Management CRUD
        Route::resource('users', UserController::class);

        // Classes Management (Create & Assign Instructors)
        Route::resource('get-classes', ClassController::class)->except(['show']);
        Route::post('/get-classes/{class}/cancel', [ClassController::class, 'cancelClassSchedule'])->name('get-classes.cancel');

        // Services Management
        Route::resource('services', ServiceController::class)->except(['show']);

        // Products Management (Shop)
        Route::resource('products', ProductController::class)->except(['show']);
        Route::delete('/products/images/{image}', [ProductController::class, 'destroyImage'])->name('products.image.destroy');

        // Category Management
        Route::resource('categories', CategoryController::class);

        // Service Requests (Maintenance/Repair Assign to Nearby Instructor)
        Route::get('/service-requests', [ServiceController::class, 'adminRequests'])->name('services.requests');
        Route::post('/service-requests/{serviceRequest}/assign', [ServiceController::class, 'assignInstructor'])->name('services.requests.assign');

        // Class Bookings Management
        Route::get('/class-bookings', [ClassController::class, 'adminBookings'])->name('class-bookings.index');

        // Orders Management (Shop Orders)
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
        Route::put('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');

        // Exams & Results Management
        Route::resource('exams', ExamController::class);
        Route::post('/exams/upload-result', [ExamController::class, 'uploadResult'])->name('exams.upload-result');

        // Instructor Pathway Approvals
        Route::get('/instructor-applications', [InstructorPathwayController::class, 'index'])->name('instructor-applications.index');
        Route::post('/instructor-applications/{id}/approve', [InstructorPathwayController::class, 'approve'])->name('instructor-applications.approve');
        Route::post('/instructor-applications/{id}/reject', [InstructorPathwayController::class, 'reject'])->name('instructor-applications.reject');

        // Specialization Management
        Route::get('/specializations', [SpecializationNews::class, 'specializations'])->name('specializations.index');
        Route::get('/specializations/create', [SpecializationNews::class, 'specializationsCreate'])->name('specializations.create');
        Route::post('/specializations', [SpecializationNews::class, 'specializationsStore'])->name('specializations.store');
        Route::get('/specializations/{specialization}/edit', [SpecializationNews::class, 'specializationsEdit'])->name('specializations.edit');
        Route::put('/specializations/{specialization}', [SpecializationNews::class, 'specializationsUpdate'])->name('specializations.update');
        Route::delete('/specializations/{specialization}', [SpecializationNews::class, 'specializationsDestroy'])->name('specializations.destroy');

        // News Management
        Route::get('/news', [SpecializationNews::class, 'news'])->name('news.index');
        Route::get('/news/create', [SpecializationNews::class, 'newsCreate'])->name('news.create');
        Route::post('/news', [SpecializationNews::class, 'newsStore'])->name('news.store');
        Route::get('/news/{news}/edit', [SpecializationNews::class, 'newsEdit'])->name('news.edit');
        Route::put('/news/{news}', [SpecializationNews::class, 'newsUpdate'])->name('news.update');
        Route::delete('/news/{news}', [SpecializationNews::class, 'newsDestroy'])->name('news.destroy');

        // Inquiries & Newsletters
        Route::get('/inquiries/{id?}', [SiteManagement::class, 'inquiries'])->name('inquiries.index');
        Route::get('/newsletters', [SiteManagement::class, 'getNewsletters'])->name('newsletters');
        Route::get('/newsletters/export', [SiteManagement::class, 'exportNewsletters'])->name('newsletters.export');

        // Site Settings
        Route::get('/site-setting', [ConfigController::class, 'index'])->name('site-setting.index');
        Route::post('/site-setting/update', [ConfigController::class, 'update'])->name('site-setting.update');
    });

    /*
    |--------------------------------------------------------------------------
    | Student Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:student'])->prefix('student')->as('student.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'student'])->name('dashboard');

        // Class Booking & Payment
        Route::post('/classes/{id}/book', [ClassController::class, 'bookClass'])->name('classes.book');
        Route::get('/my-classes', [ClassController::class, 'studentClasses'])->name('my-classes');
        Route::post('/my-classes/{booking}/cancel', [ClassController::class, 'cancelClass'])->name('my-classes.cancel');

        // Certificate Center
        Route::get('/certificates/{booking}/download', [ClassController::class, 'downloadCertificate'])->name('certificates.download');

        // Exam Results & Certificates
        Route::get('/my-results', [ExamController::class, 'studentResults'])->name('my-results');

        // Apply for Instructor Pathway
        Route::get('/apply-instructor', [InstructorPathwayController::class, 'applyForm'])->name('apply-instructor');
        Route::post('/apply-instructor', [InstructorPathwayController::class, 'submitApplication'])->name('apply-instructor.submit');

        // Student Orders History
        Route::get('/my-orders', [OrderController::class, 'studentOrders'])->name('my-orders');

        // Public Booking Routes
        Route::get('/class-booking/{id}', [OrderController::class, 'classBooking'])->name('class-booking');
        Route::post('/booking-class', [OrderController::class, 'submitClassBooking'])->name('submit-class-booking');

        // Payment Gateway Callbacks
        Route::get('/class-booking/{id}/stripe/success', [OrderController::class, 'stripeSuccess'])->name('class-booking.stripe-success');
        Route::get('/class-booking/{id}/stripe/cancel', [OrderController::class, 'paymentCancelled'])->name('class-booking.stripe-cancel');
        Route::get('/class-booking/{id}/paypal/return', [OrderController::class, 'paypalReturn'])->name('class-booking.paypal-return');
        Route::get('/class-booking/{id}/paypal/cancel', [OrderController::class, 'paymentCancelled'])->name('class-booking.paypal-cancel');
    });

    /*
    |--------------------------------------------------------------------------
    | Instructor Routes
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:instructor'])->prefix('instructor')->as('instructor.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'instructor'])->name('dashboard');

        // Assigned Classes & Students Attendance
        Route::get('/my-schedule', [InstructorController::class, 'schedule'])->name('my-schedule');
        Route::get('/classes/{class}/students', [InstructorController::class, 'classStudents'])->name('class-students');
        Route::post('/classes/{class}/conduct', [InstructorController::class, 'markConducted'])->name('classes.conduct');
        Route::post('/classes/{class}/cancel', [InstructorController::class, 'cancelClass'])->name('classes.cancel');

        // Results & Certificates
        Route::post('/bookings/{booking}/result', [InstructorController::class, 'storeResult'])->name('bookings.result');
        Route::post('/bookings/{booking}/certificate', [InstructorController::class, 'uploadCertificate'])->name('bookings.certificate');

        // Assigned Maintenance / Repair Service Requests
        Route::get('/service-requests', [ServiceController::class, 'instructorRequests'])->name('service-requests');
        Route::post('/service-requests/{serviceRequest}/accept', [ServiceController::class, 'acceptRequest'])->name('service-requests.accept');
        Route::post('/service-requests/{serviceRequest}/decline', [ServiceController::class, 'declineRequest'])->name('service-requests.decline');
        Route::post('/service-requests/{serviceRequest}/complete', [ServiceController::class, 'completeRequest'])->name('service-requests.complete');
    });

    Route::middleware(['role:customer'])->prefix('customer')->as('customer.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'customer'])->name('dashboard');
    });

});

// Authentication Routes (Laravel Breeze / Fortify / UI)
require __DIR__.'/auth.php';