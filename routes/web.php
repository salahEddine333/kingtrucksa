<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\PlanController as AdminPlanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\Admin\SubscriptionManagementController;
use App\Http\Controllers\TransportDocument1Controller;
use App\Http\Controllers\TransportDocument2Controller;
use App\Http\Controllers\TripController;
use App\Http\Controllers\WaybillController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\Admin\SettingController;

use App\Http\Controllers\Admin\DriverController as AdminDriverController;
use App\Http\Controllers\Admin\VehicleController as AdminVehicleController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\User\TransactionController as UserTransactionController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\TermsPolicyController;
use App\Http\Controllers\Admin\ChatController;
use App\Http\Controllers\User\ChatController as UserChatController;
use App\Http\Controllers\User\MultiAIChatController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Admin\PaymentStatusController;

// Sitemap Routes
Route::get('/google-map', [SitemapController::class, 'index'])->name('sitemap.google');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap.xml');

Route::get('/optimize-clear', function () {
    try {
        \Artisan::call('optimize:clear');
        return response()->json([
            'success' => true,
            'message' => 'Optimize clear completed successfully',
            'output' => \Artisan::output()
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }
});

// API Routes for search functionality
Route::prefix('api')->name('api.')->group(function () {
    Route::get('/good-types/search', [TripController::class, 'searchGoodTypes'])->name('good-types.search');
    Route::get('/cities/by-governorate/{governorate}', [TripController::class, 'getCitiesByGovernorate'])->name('cities.by-governorate');
});

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');
Route::get('/contact-info', [WelcomeController::class, 'contact'])->name('contact.info');
Route::get('/privacy-info', [WelcomeController::class, 'privacy'])->name('privacy.info');
Route::get('/terms-and-policy', [WelcomeController::class, 'termsPolicy'])->name('terms.policy');
Route::get('/terms-policy/get', [WelcomeController::class, 'getTermsPolicy'])->name('welcome.get-terms-policy');

Route::post('/language/switch', function (\Illuminate\Http\Request $request) {
    $locale = $request->input('locale');
    if (in_array($locale, ['en', 'ar', 'ur', 'fa', 'hi'])) {
        session(['locale' => $locale]);

        // Get the current URL and replace locale parameter
        $redirectUrl = url()->previous();
        $cleanUrl = preg_replace('/[?&]locale=[^&]*/', '', $redirectUrl);
        $cleanUrl = rtrim($cleanUrl, '?&');
        $separator = str_contains($cleanUrl, '?') ? '&' : '?';
        $urlWithLocale = $cleanUrl . $separator . 'locale=' . $locale;

        return redirect()->to($urlWithLocale);
    }
    return redirect()->back();
})->name('language.switch');

//Route::get('/language/{locale}', function ($locale) {
//    if (in_array($locale, ['en', 'ar', 'ur', 'fa', 'hi'])) {
//        session(['locale' => $locale]);
//    }
//    return redirect()->back();
//})->name('language.switch.get');

// Handle locale from query parameter for all pages
//Route::get('/{any}', function (\Illuminate\Http\Request $request, $any = null) {
//    if ($request->has('locale')) {
//        $locale = $request->query('locale');
//        if (in_array($locale, ['en', 'ar', 'ur', 'fa', 'hi'])) {
//            session(['locale' => $locale]);
//            app()->setLocale($locale);
//        }
//
//        // Remove the locale parameter from URL but stay on the same page
//        $urlWithoutLocale = $request->fullUrlWithoutQuery('locale');
//        return redirect()->to($urlWithoutLocale);
//    }
//
//    // If no locale parameter, continue with normal request
//    return app('router')->dispatch($request);
//})->where('any', '.*')->name('locale.query.handler');

Route::get('/storage/link', function () {
    $source = storage_path('app/public');
    $destination = public_path('storage');

    // Use the File facade to copy directory
    \Illuminate\Support\Facades\File::copyDirectory($source, $destination);

    return redirect('/')->with('success', __('messages.storage_files_copied_successfully'));
});

Route::get('/migrate', function () {
    try {
        \Artisan::call('migrate', ['--force' => true]);
        return response()->json(['message' => 'Migration completed successfully']);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

Route::get('/seed', function () {
    try {
        \Artisan::call('db:seed', ['--force' => true]);
        return response()->json(['message' => 'All seeders completed successfully']);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

Route::get('/seed/{class}', function ($class) {
    try {
        \Artisan::call('db:seed', [
            '--class' => $class,
            '--force' => true
        ]);
        return response()->json([
            'message' => "Seeder {$class} completed successfully",
            'output' => \Artisan::output()
        ]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

// Subscription Routes
Route::prefix('subscriptions')->name('subscriptions.')->group(function () {
    Route::get('/', [SubscriptionController::class, 'index'])->name('index');
    Route::get('/plans/{plan}', [SubscriptionController::class, 'show'])->name('show');

    // Protected routes
    Route::middleware('auth')->group(function () {
        Route::post('/plans/{plan}/checkout', [SubscriptionController::class, 'checkout'])->name('checkout');
        Route::post('/direct-payment/{transaction}', [SubscriptionController::class, 'confirmDirectPayment'])->name('confirm-direct-payment');
        Route::post('/{transaction}/process-moyasar-payment', [SubscriptionController::class, 'processMoyasarPayment'])->name('process-moyasar-payment');
        Route::post('/{transaction}/process-moyasar-iframe-payment', [SubscriptionController::class, 'processMoyasarIframePayment'])->name('process-moyasar-iframe-payment');
        Route::get('/my-subscription', [SubscriptionController::class, 'mySubscription'])->name('my-subscription');
        Route::delete('/{subscription}/cancel', [SubscriptionController::class, 'cancel'])->name('cancel');
    });

    // Payment callback routes
    Route::post('/payment-callback/{provider}', [SubscriptionController::class, 'paymentCallback'])->name('payment-callback');
    Route::get('/payment-callback/{provider}', [SubscriptionController::class, 'paymentCallback']);
});

// User Transaction Routes
Route::middleware('auth')->prefix('transactions')->name('user.transactions.')->group(function () {
    Route::get('/', [UserTransactionController::class, 'index'])->name('index');
    Route::get('/{transaction}', [UserTransactionController::class, 'show'])->name('show');
    Route::get('/{transaction}/download-invoice', [UserTransactionController::class, 'downloadInvoice'])->name('download-invoice');
    Route::post('/{transaction}/retry', [UserTransactionController::class, 'retry'])->name('retry');
});

// User Chat Routes
Route::middleware('auth')->prefix('chat')->name('user.chat.')->group(function () {
    Route::post('/session', [UserChatController::class, 'createSession'])->name('create-session');
    Route::get('/sessions', [UserChatController::class, 'getSessions'])->name('get-sessions');
    Route::get('/session/{sessionId}', [UserChatController::class, 'getSession'])->name('get-session');
    Route::get('/messages/{sessionId}', [UserChatController::class, 'getMessages'])->name('get-messages');
    Route::post('/message', [UserChatController::class, 'sendMessage'])->name('send-message');
    Route::delete('/session/{sessionId}', [UserChatController::class, 'deleteSession'])->name('delete-session');
    Route::post('/process-file-for-trip', [UserChatController::class, 'processFileForTrip'])->name('process-file-for-trip');
    Route::post('/create-trip', [UserChatController::class, 'createTripFromChatbot'])->name('create-trip');
});

// Multi AI Chat Routes
Route::middleware('auth')->prefix('multi-ai-chat')->name('user.multi-ai-chat.')->group(function () {
    Route::get('/website-status', [MultiAIChatController::class, 'checkWebsiteStatus'])->name('website-status');
    Route::post('/select-website', [MultiAIChatController::class, 'selectWebsite'])->name('select-website');
    Route::get('/chat-list', [MultiAIChatController::class, 'getChatList'])->name('chat-list');
    Route::post('/create-chat', [MultiAIChatController::class, 'createChat'])->name('create-chat');
    Route::post('/send-message', [MultiAIChatController::class, 'sendMessage'])->name('send-message');
    Route::post('/generate-image', [MultiAIChatController::class, 'generateImage'])->name('generate-image');
    Route::get('/sessions', [MultiAIChatController::class, 'getSessions'])->name('sessions');
    Route::get('/session/{sessionId}', [MultiAIChatController::class, 'getSession'])->name('session');
    Route::delete('/session/{sessionId}', [MultiAIChatController::class, 'deleteSession'])->name('delete-session');
    Route::get('/images', [MultiAIChatController::class, 'getGeneratedImages'])->name('images');
    Route::delete('/image/{imageId}', [MultiAIChatController::class, 'deleteImage'])->name('delete-image');
});

// User Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::post('/password/send-otp', [LoginController::class, 'sendPasswordResetOtp'])->name('password.send-otp');
Route::post('/password/reset-with-otp', [LoginController::class, 'resetPasswordWithOtp'])->name('password.reset-with-otp');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

// Phone Verification Routes
Route::get('/verify-phone', [RegisterController::class, 'showVerifyPhone'])->name('verify.phone');
Route::post('/verify-phone', [RegisterController::class, 'verifyPhone']);
Route::post('/resend-otp', [RegisterController::class, 'resendOtp'])->name('resend.otp');

// User Dashboard Routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Vehicle Routes
    Route::resource('vehicles', VehicleController::class);
    Route::post('/vehicles/{vehicle}/quick-trip', [TripController::class, 'quickCreate'])->name('vehicles.quick-trip');

    // Driver Routes
    Route::resource('drivers', DriverController::class);
    Route::patch('drivers/{driver}/toggle-status', [DriverController::class, 'toggleStatus'])->name('drivers.toggle-status');
    // Waybill Routes
    //Route::resource('trips', TripController::class);

    // Trip Routes - Explicit Definition
    Route::get('/trips', [TripController::class, 'index'])->name('trips.index');
    Route::get('/trips/create', [TripController::class, 'create'])->name('trips.create');
    Route::post('/trips', [TripController::class, 'store'])->name('trips.store');
    Route::get('/trips/{trip}', [TripController::class, 'show'])->name('trips.show');
    Route::get('/trips/{trip}/edit', [TripController::class, 'edit'])->name('trips.edit');
    Route::put('/trips/{trip}', [TripController::class, 'update'])->name('trips.update');
    Route::delete('/trips/{trip}', [TripController::class, 'destroy'])->name('trips.destroy');

    Route::get('/trips/{trip}/get-vehicle-driver', [TripController::class, 'getVehicleAndDriver'])->name('trips.get-vehicle-driver');

    Route::post('/trips/{trip}/update-vehicle-driver', [TripController::class, 'updateVehicleOrDriver'])
        ->name('trips.update-vehicle-driver');
    Route::get('/trips/{trip}/print', [TripController::class, 'printTrip'])->name('trips.print');
    Route::post('/trips/{trip}/post-creation-actions', [TripController::class, 'handlePostCreationActions'])->name('trips.post-creation-actions');
    Route::post('/trips/upload-file', [TripController::class, 'processFileUpload'])->name('trips.upload-file');
    Route::resource('waybills', WaybillController::class);
    Route::post('/waybills/{waybill}/cancel', [WaybillController::class, 'cancel'])->name('waybills.cancel');
    Route::post('/waybills/{waybill}/close', [WaybillController::class, 'close'])->name('waybills.close');
    //
    Route::resource('transport-documents1', TransportDocument1Controller::class);
    //
    Route::resource('transport-documents2', TransportDocument2Controller::class);
});

// API Routes for Bayan integration
Route::prefix('api/bayan')->name('api.bayan.')->group(function () {
    Route::get('/trip/{id}/print', [TripController::class, 'printTrip'])->name('trip.print');
    Route::put('/trip/{id}/update-vehicle-driver', [TripController::class, 'updateVehicleDriver'])->name('trip.update-vehicle-driver');
    Route::post('/waybill/{id}/close', [WaybillController::class, 'close'])->name('waybill.close');
    Route::post('/waybill/{id}/cancel', [WaybillController::class, 'cancel'])->name('waybill.cancel');
});

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::prefix('subscriptions')->name('subscriptions.')->group(function () {
        Route::get('/dashboard', [SubscriptionManagementController::class, 'dashboard'])->name('dashboard');
        Route::get('/', [SubscriptionManagementController::class, 'subscriptions'])->name('index');
        Route::get('/transactions', [SubscriptionManagementController::class, 'transactions'])->name('transactions');
        Route::post('/transactions/{transaction}/approve', [SubscriptionManagementController::class, 'approveDirectPayment'])->name('approve-direct-payment');
        Route::post('/transactions/{transaction}/reject', [SubscriptionManagementController::class, 'rejectDirectPayment'])->name('reject-direct-payment');
    });
    // auth
    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'login']);
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');

    // Admin Dashboard Routes
    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('users', AdminUserController::class);
        // Plans Management
        Route::resource('plans', AdminPlanController::class);
        Route::patch('plans/{plan}/toggle-status', [AdminPlanController::class, 'toggleStatus'])->name('plans.toggle-status');
        Route::patch('plans/{plan}/toggle-recommended', [AdminPlanController::class, 'toggleRecommended'])->name('plans.toggle-recommended');
        Route::patch('plans/{plan}/move-up', [AdminPlanController::class, 'moveUp'])->name('plans.move-up');
        Route::patch('plans/{plan}/move-down', [AdminPlanController::class, 'moveDown'])->name('plans.move-down');
        Route::post('plans/update-order', [AdminPlanController::class, 'updateOrder'])->name('plans.update-order');

        // Driver Routes
        Route::resource('drivers', AdminDriverController::class);
        // Vehicles Routes
        Route::resource('vehicles', AdminVehicleController::class);
        // Vehicle Locomotive Types Routes
        Route::resource('vehicle-locomotive-types', \App\Http\Controllers\Admin\VehicleLocomotiveTypeController::class);
        Route::get('vehicle_locomotive_types/import_view', [\App\Http\Controllers\Admin\VehicleLocomotiveTypeController::class, 'importView'])->name('vehicle-locomotive-types.import-view');
        Route::post('vehicle-locomotive-types/import', [\App\Http\Controllers\Admin\VehicleLocomotiveTypeController::class, 'import'])->name('vehicle-locomotive-types.import');
        // Good Types Routes
        Route::resource('good-types', \App\Http\Controllers\Admin\GoodTypeController::class);
        // Trips Routes
        Route::prefix('trips')->name('trips.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\TripController::class, 'index'])->name('index');
            Route::get('/export', [\App\Http\Controllers\Admin\TripController::class, 'export'])->name('export');
            Route::get('/{trip}', [\App\Http\Controllers\Admin\TripController::class, 'show'])->name('show');
            Route::get('/{trip}/edit', [\App\Http\Controllers\Admin\TripController::class, 'edit'])->name('edit');
            Route::put('/{trip}', [\App\Http\Controllers\Admin\TripController::class, 'update'])->name('update');
            Route::delete('/{trip}', [\App\Http\Controllers\Admin\TripController::class, 'destroy'])->name('destroy');
        });
        // transactions route
        Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
        Route::get('transactions/export', [TransactionController::class, 'export'])->name('transactions.export');
        Route::put('transactions/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');
        // Payment Methods Management
        Route::prefix('payment-methods')->name('payment-methods.')->group(function () {
            Route::get('/', [PaymentMethodController::class, 'index'])->name('index');
            Route::get('/create', [PaymentMethodController::class, 'create'])->name('create');
            Route::post('/', [PaymentMethodController::class, 'store'])->name('store');
            Route::get('/{paymentMethod}', [PaymentMethodController::class, 'show'])->name('show');
            Route::get('/{paymentMethod}/edit', [PaymentMethodController::class, 'edit'])->name('edit');
            Route::put('/{paymentMethod}', [PaymentMethodController::class, 'update'])->name('update');
            Route::delete('/{paymentMethod}', [PaymentMethodController::class, 'destroy'])->name('destroy');
            Route::patch('/{paymentMethod}/toggle-status', [PaymentMethodController::class, 'toggleStatus'])->name('toggle-status');
            Route::post('/update-order', [PaymentMethodController::class, 'updateOrder'])->name('update-order');
        });
        // Transaction Management
        Route::prefix('transactions')->name('transactions.')->group(function () {
            Route::get('/', [AdminTransactionController::class, 'index'])->name('index');
            Route::get('/export', [AdminTransactionController::class, 'export'])->name('export');
            Route::get('/{transaction}', [AdminTransactionController::class, 'show'])->name('show');
            Route::put('/{transaction}', [AdminTransactionController::class, 'update'])->name('update');
            Route::get('/{transaction}/download-invoice', [AdminTransactionController::class, 'downloadInvoice'])->name('download-invoice');
        });

        // Payment Status Management
        Route::prefix('payment-status')->name('payment-status.')->group(function () {
            Route::get('/', [PaymentStatusController::class, 'index'])->name('index');
            Route::get('/{transaction}', [PaymentStatusController::class, 'show'])->name('show');
            Route::post('/{transaction}/refresh', [PaymentStatusController::class, 'refresh'])->name('refresh');
            Route::get('/webhook-events/list', [PaymentStatusController::class, 'webhookEvents'])->name('webhook-events');
            Route::post('/webhook-events/{event}/retry', [PaymentStatusController::class, 'retryWebhookEvent'])->name('webhook-retry');
            Route::get('/{transaction}/history', [PaymentStatusController::class, 'statusHistory'])->name('history');
        });

        // Reports & Statistics
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\ReportsController::class, 'index'])->name('index');
            Route::get('/export', [\App\Http\Controllers\Admin\ReportsController::class, 'export'])->name('export');
        });

        // Settings Management
        Route::resource('settings', SettingController::class);
        Route::patch('/settings/{setting}/toggle-status', [SettingController::class, 'toggleStatus'])->name('settings.toggle-status');
        Route::post('/settings/update-order', [SettingController::class, 'updateOrder'])->name('settings.update-order');

        // Terms & Policy Management
        Route::resource('terms-policies', TermsPolicyController::class);
        Route::patch('/terms-policies/{termsPolicy}/toggle-status', [TermsPolicyController::class, 'toggleStatus'])->name('terms-policies.toggle-status');

        // Chat Routes
        Route::prefix('chat')->name('chat.')->group(function () {
            Route::get('/', [ChatController::class, 'index'])->name('index');
            Route::post('/session', [ChatController::class, 'createSession'])->name('create-session');
            Route::get('/session/{sessionId}', [ChatController::class, 'getSession'])->name('get-session');
            Route::post('/message', [ChatController::class, 'storeMessage'])->name('store-message');
            Route::get('/messages/{sessionId}', [ChatController::class, 'getMessages'])->name('get-messages');
            Route::post('/transcribe', [ChatController::class, 'transcribe'])->name('transcribe');
            Route::get('/languages', [ChatController::class, 'getLanguages'])->name('languages');
            Route::delete('/session/{sessionId}', [ChatController::class, 'deleteSession'])->name('delete-session');
            Route::get('/check-audio-dependencies', [ChatController::class, 'checkAudioDependencies'])->name('check-audio-dependencies');
        });
    });
});
