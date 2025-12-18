<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public Routes
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('auth.login');
})->name('login')->middleware('guest');

Route::post('/login', function (\Illuminate\Http\Request $request) {
    // Rate limiting
    $key = 'login.' . $request->ip();
    if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($key, 5)) {
        $seconds = \Illuminate\Support\Facades\RateLimiter::availableIn($key);
        return back()->withErrors([
            'email' => "Too many login attempts. Please try again in {$seconds} seconds.",
        ])->onlyInput('email');
    }

    $credentials = $request->validate([
        'email' => ['required', 'string', 'email', 'max:255'],
        'password' => ['required', 'string', 'min:8', 'max:255'],
    ], [
        'email.email' => 'Please enter a valid email address.',
        'email.required' => 'Email address is required.',
        'password.required' => 'Password is required.',
        'password.min' => 'Password must be at least 8 characters.',
    ]);

    if (\Illuminate\Support\Facades\Auth::attempt($credentials, $request->boolean('remember'))) {
        \Illuminate\Support\Facades\RateLimiter::clear($key);
        $request->session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }

    \Illuminate\Support\Facades\RateLimiter::hit($key, 60);

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->onlyInput('email');
})->name('login.post')->middleware('throttle:login');

Route::post('/logout', function (\Illuminate\Http\Request $request) {
    \Illuminate\Support\Facades\Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout')->middleware('auth');

// Secure Route Handler (must be before other routes)
Route::get('/secure/{token}', function (\Illuminate\Http\Request $request, $token) {
    // Validate token length (should be at least 50 characters)
    if (strlen($token) < 50) {
        abort(404, 'Invalid secure route token');
    }

    $secureRoute = \App\Models\SecureRoute::resolveSecureToken($token);

    if (!$secureRoute) {
        abort(404, 'Secure route not found or expired');
    }

    // Get the route name and params
    $routeName = $secureRoute->route_name;
    $params = $secureRoute->route_params ?? [];

    // Get route information
    $route = \Illuminate\Support\Facades\Route::getRoutes()->getByName($routeName);

    if (!$route) {
        abort(404, 'Route not found');
    }

    // Get the controller and action
    $action = $route->getAction();

    // Handle controller action (Laravel 11 uses array syntax)
    if (isset($action['controller'])) {
        $controllerString = $action['controller'];

        // Check if it's array syntax [Controller::class, 'method']
        if (is_array($controllerString)) {
            [$controller, $method] = $controllerString;
        } else {
            // Handle string syntax 'Controller@method' or 'Controller::method'
            if (strpos($controllerString, '@') !== false) {
                [$controller, $method] = explode('@', $controllerString);
            } elseif (strpos($controllerString, '::') !== false) {
                [$controller, $method] = explode('::', $controllerString);
            } else {
                abort(500, 'Invalid controller format');
            }
        }

        // Resolve controller with dependency injection
        $controllerInstance = app($controller);

        // Prepare method parameters
        $reflection = new \ReflectionMethod($controller, $method);
        $methodParams = [];

        foreach ($reflection->getParameters() as $param) {
            $paramName = $param->getName();

            // If Request is needed, inject it
            if ($param->getType() && $param->getType()->getName() === 'Illuminate\Http\Request') {
                $methodParams[] = $request;
            }
            // If param exists in route params, use it
            elseif (isset($params[$paramName])) {
                $methodParams[] = $params[$paramName];
            }
            // If param has default value, use it
            elseif ($param->isDefaultValueAvailable()) {
                $methodParams[] = $param->getDefaultValue();
            }
            // Otherwise, use null
            else {
                $methodParams[] = null;
            }
        }

        return $controllerInstance->$method(...$methodParams);
    }

    // If it's a closure, call it
    if (isset($action['uses']) && $action['uses'] instanceof \Closure) {
        return call_user_func_array($action['uses'], array_values($params));
    }

    // Fallback to redirect if we can't resolve
    return redirect()->route($routeName, $params);
})->name('secure.route')->middleware(['auth', 'throttle:secure-route']);

// Dashboard Route
Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

// Notification Routes
Route::middleware('auth')->group(function () {
    Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    
    // Global Search
    Route::get('/search', [App\Http\Controllers\SearchController::class, 'search'])->name('search');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
| Only accessible by users with 'admin' role
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Admin Dashboard
    Route::get('/', function () {
        return view('dashboard');
    })->name('dashboard');

    // Maintenance Mode Routes
    Route::prefix('maintenance')->name('maintenance.')->group(function () {
        Route::post('/down', [App\Http\Controllers\MaintenanceController::class, 'down'])->name('down');
        Route::post('/up', [App\Http\Controllers\MaintenanceController::class, 'up'])->name('up');
        Route::get('/status', [App\Http\Controllers\MaintenanceController::class, 'status'])->name('status');
    });

    // Consolidated Ledger
    Route::prefix('ledger')->name('ledger.')->group(function () {
        Route::get('/consolidated', [App\Http\Controllers\ConsolidatedLedgerController::class, 'index'])->name('consolidated');
    });

    // User Management
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [App\Http\Controllers\UserController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\UserController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\UserController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [App\Http\Controllers\UserController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\UserController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\UserController::class, 'destroy'])->name('destroy');
    });

    // Role & Permission Management
    Route::prefix('roles')->name('roles.')->group(function () {
        Route::get('/', [App\Http\Controllers\RoleController::class, 'index'])->name('index');
        Route::post('/', [App\Http\Controllers\RoleController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [App\Http\Controllers\RoleController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\RoleController::class, 'update'])->name('update');
        Route::put('/{id}/permissions', [App\Http\Controllers\RoleController::class, 'updatePermissions'])->name('permissions.update');
        Route::delete('/{id}', [App\Http\Controllers\RoleController::class, 'destroy'])->name('destroy');
    });

    // Permissions Management
    Route::prefix('permissions')->name('permissions.')->group(function () {
        Route::get('/', [App\Http\Controllers\PermissionController::class, 'index'])->name('index');
        Route::post('/', [App\Http\Controllers\PermissionController::class, 'store'])->name('store');
        Route::put('/{id}', [App\Http\Controllers\PermissionController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\PermissionController::class, 'destroy'])->name('destroy');
    });

    // Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [App\Http\Controllers\SettingsController::class, 'index'])->name('index');
    });

    // Help
    Route::prefix('help')->name('help.')->group(function () {
        Route::get('/', [App\Http\Controllers\HelpController::class, 'index'])->name('index');
    });

    // Car Management
    Route::prefix('cars')->name('cars.')->group(function () {
        Route::get('/', [App\Http\Controllers\CarController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\CarController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\CarController::class, 'store'])->name('store');
        Route::get('/{id}', [App\Http\Controllers\CarController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [App\Http\Controllers\CarController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\CarController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\CarController::class, 'destroy'])->name('destroy');
        Route::patch('/{id}/update-status', [App\Http\Controllers\CarController::class, 'updateStatus'])->name('updateStatus');

        // Car Expenses
        Route::prefix('{carId}/expenses')->name('expenses.')->group(function () {
            Route::get('/', [App\Http\Controllers\CarExpenseController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\CarExpenseController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\CarExpenseController::class, 'store'])->name('store');
            Route::get('/{id}', [App\Http\Controllers\CarExpenseController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [App\Http\Controllers\CarExpenseController::class, 'edit'])->name('edit');
            Route::put('/{id}', [App\Http\Controllers\CarExpenseController::class, 'update'])->name('update');
            Route::delete('/{id}', [App\Http\Controllers\CarExpenseController::class, 'destroy'])->name('destroy');
        });
    });

    // Website Cars Management (Cars for external websites)
    Route::prefix('website-cars')->name('website-cars.')->group(function () {
        Route::get('/', [App\Http\Controllers\WebsiteCarController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\WebsiteCarController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\WebsiteCarController::class, 'store'])->name('store');
        Route::get('/{websiteCar}', [App\Http\Controllers\WebsiteCarController::class, 'show'])->name('show');
        Route::get('/{websiteCar}/edit', [App\Http\Controllers\WebsiteCarController::class, 'edit'])->name('edit');
        Route::put('/{websiteCar}', [App\Http\Controllers\WebsiteCarController::class, 'update'])->name('update');
        Route::delete('/{websiteCar}', [App\Http\Controllers\WebsiteCarController::class, 'destroy'])->name('destroy');
        Route::post('/{websiteCar}/toggle-status', [App\Http\Controllers\WebsiteCarController::class, 'toggleStatus'])->name('toggle-status');
        Route::post('/{websiteCar}/delete-gallery-image', [App\Http\Controllers\WebsiteCarController::class, 'deleteGalleryImage'])->name('delete-gallery-image');
    });

    // Driver Management
    Route::prefix('drivers')->name('drivers.')->group(function () {
        Route::get('/', [App\Http\Controllers\DriverController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\DriverController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\DriverController::class, 'store'])->name('store');
        Route::get('/{id}', [App\Http\Controllers\DriverController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [App\Http\Controllers\DriverController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\DriverController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\DriverController::class, 'destroy'])->name('destroy');
    });

    // Booking Management
    Route::prefix('bookings')->name('bookings.')->group(function () {
        Route::get('/', [App\Http\Controllers\BookingController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\BookingController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\BookingController::class, 'store'])->name('store');
        Route::get('/{id}', [App\Http\Controllers\BookingController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [App\Http\Controllers\BookingController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\BookingController::class, 'update'])->name('update');
        Route::post('/{id}/complete', [App\Http\Controllers\BookingController::class, 'complete'])->name('complete');
        Route::post('/{id}/cancel', [App\Http\Controllers\BookingController::class, 'cancel'])->name('cancel');
        Route::get('/{id}/swap-for-repair', [App\Http\Controllers\BookingController::class, 'showSwapForRepair'])->name('swap-for-repair');
        Route::post('/{id}/swap-for-repair', [App\Http\Controllers\BookingController::class, 'swapForRepair'])->name('swap-for-repair.store');
    });

    // Driver Mileage Reports
    Route::prefix('drivers/{driverId}/reports')->name('drivers.reports.')->group(function () {
        Route::get('/', [App\Http\Controllers\DriverMileageReportController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\DriverMileageReportController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\DriverMileageReportController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [App\Http\Controllers\DriverMileageReportController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\DriverMileageReportController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\DriverMileageReportController::class, 'destroy'])->name('destroy');
    });

    // Driver Ledger & Invoices
    Route::prefix('drivers/{driverId}/ledger')->name('drivers.ledger.')->group(function () {
        Route::get('/', [App\Http\Controllers\DriverLedgerController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\DriverLedgerController::class, 'create'])->name('create');
        Route::get('/auto-generate', [App\Http\Controllers\DriverLedgerController::class, 'autoGenerate'])->name('auto-generate');
        Route::post('/auto-generate', [App\Http\Controllers\DriverLedgerController::class, 'storeAutoGenerate'])->name('store-auto-generate');
        Route::post('/', [App\Http\Controllers\DriverLedgerController::class, 'store'])->name('store');
        Route::get('/{id}', [App\Http\Controllers\DriverLedgerController::class, 'show'])->name('show');
        Route::get('/{id}/print', [App\Http\Controllers\DriverLedgerController::class, 'print'])->name('print');
        Route::get('/{id}/edit', [App\Http\Controllers\DriverLedgerController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\DriverLedgerController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\DriverLedgerController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('drivers/{driverId}/invoices')->name('drivers.invoices.')->group(function () {
        Route::get('/create', [App\Http\Controllers\DriverInvoiceController::class, 'create'])->name('create');
        Route::get('/booking-info', [App\Http\Controllers\DriverInvoiceController::class, 'getBookingInfo'])->name('booking-info');
        Route::get('/create-sub/{parentInvoiceId}', [App\Http\Controllers\DriverInvoiceController::class, 'createSubInvoice'])->name('create-sub');
        Route::post('/', [App\Http\Controllers\DriverInvoiceController::class, 'store'])->name('store');
        Route::post('/auto-generate', [App\Http\Controllers\DriverInvoiceController::class, 'autoGenerate'])->name('auto-generate');
        Route::post('/{id}/right-off', [App\Http\Controllers\DriverInvoiceController::class, 'applyRightOff'])->name('right-off');
        Route::get('/{id}', [App\Http\Controllers\DriverInvoiceController::class, 'show'])->name('show');
        Route::get('/{id}/print', [App\Http\Controllers\DriverInvoiceController::class, 'print'])->name('print');
        Route::get('/{id}/edit', [App\Http\Controllers\DriverInvoiceController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\DriverInvoiceController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\DriverInvoiceController::class, 'destroy'])->name('destroy');
        // AJAX status update for invoices
        Route::patch('/{id}/update-status', [App\Http\Controllers\DriverInvoiceController::class, 'updateStatus'])->name('updateStatus');
        // Penalty toggle (waive/restore) - AJAX
        Route::post('/{invoiceId}/penalties/{penaltyId}/toggle', [App\Http\Controllers\DriverInvoiceController::class, 'togglePenalty'])->name('penalties.toggle');
        Route::get('/{invoiceId}/penalties', [App\Http\Controllers\DriverInvoiceController::class, 'getPenalties'])->name('penalties.list');
    });

    // Auto-generate invoices for all drivers
    Route::post('/invoices/auto-generate-all', [App\Http\Controllers\DriverInvoiceController::class, 'autoGenerateAll'])->name('invoices.auto-generate-all');

    // All Invoices Index
    Route::get('/invoices', [App\Http\Controllers\DriverInvoiceController::class, 'index'])->name('invoices.index');

    Route::prefix('drivers/{driverId}/payments')->name('drivers.payments.')->group(function () {
        Route::get('/', [App\Http\Controllers\DriverPaymentController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\DriverPaymentController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\DriverPaymentController::class, 'store'])->name('store');
        Route::get('/details/invoice', [App\Http\Controllers\DriverPaymentController::class, 'getInvoiceDetails'])->name('details.invoice');
        Route::post('/calculate-late-fee', [App\Http\Controllers\DriverPaymentController::class, 'calculateLateFee'])->name('calculate-late-fee');
        Route::get('/{id}', [App\Http\Controllers\DriverPaymentController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [App\Http\Controllers\DriverPaymentController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\DriverPaymentController::class, 'update'])->name('update');
        // AJAX status update for payments/receipts
        Route::patch('/{id}/update-status', [App\Http\Controllers\DriverPaymentController::class, 'updateStatus'])->name('updateStatus');
        Route::delete('/{id}', [App\Http\Controllers\DriverPaymentController::class, 'destroy'])->name('destroy');
    });

    // Drivers Weekly Reports
    Route::prefix('driver-weekly-reports')->name('driver-weekly-reports.')->group(function () {
        Route::get('/', [App\Http\Controllers\DriverWeeklyReportController::class, 'index'])->name('index');
    });
});


/*
|--------------------------------------------------------------------------
| Manager Routes
|--------------------------------------------------------------------------
| Accessible by users with 'admin' or 'manager' role
*/
Route::middleware(['auth', 'role:admin,manager'])->prefix('manager')->name('manager.')->group(function () {
    // Manager Dashboard
    Route::get('/', function () {
        return view('dashboard');
    })->name('dashboard');

    // Consolidated Ledger
    Route::prefix('ledger')->name('ledger.')->group(function () {
        Route::get('/consolidated', [App\Http\Controllers\ConsolidatedLedgerController::class, 'index'])->name('consolidated');
    });

    // User Management (Manager can create Manager & Employee only)
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [App\Http\Controllers\UserController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\UserController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\UserController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [App\Http\Controllers\UserController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\UserController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\UserController::class, 'destroy'])->name('destroy');
    });

    // Car Management
    Route::prefix('cars')->name('cars.')->group(function () {
        Route::get('/', [App\Http\Controllers\CarController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\CarController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\CarController::class, 'store'])->name('store');
        Route::get('/{id}', [App\Http\Controllers\CarController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [App\Http\Controllers\CarController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\CarController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\CarController::class, 'destroy'])->name('destroy');

        // Car Expenses
        Route::prefix('{carId}/expenses')->name('expenses.')->group(function () {
            Route::get('/', [App\Http\Controllers\CarExpenseController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\CarExpenseController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\CarExpenseController::class, 'store'])->name('store');
            Route::get('/{id}', [App\Http\Controllers\CarExpenseController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [App\Http\Controllers\CarExpenseController::class, 'edit'])->name('edit');
            Route::put('/{id}', [App\Http\Controllers\CarExpenseController::class, 'update'])->name('update');
            Route::delete('/{id}', [App\Http\Controllers\CarExpenseController::class, 'destroy'])->name('destroy');
        });
    });

    // Driver Management
    Route::prefix('drivers')->name('drivers.')->group(function () {
        Route::get('/', [App\Http\Controllers\DriverController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\DriverController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\DriverController::class, 'store'])->name('store');
        Route::get('/{id}', [App\Http\Controllers\DriverController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [App\Http\Controllers\DriverController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\DriverController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\DriverController::class, 'destroy'])->name('destroy');
    });

    // Booking Management
    Route::prefix('bookings')->name('bookings.')->group(function () {
        Route::get('/', [App\Http\Controllers\BookingController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\BookingController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\BookingController::class, 'store'])->name('store');
        Route::get('/{id}', [App\Http\Controllers\BookingController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [App\Http\Controllers\BookingController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\BookingController::class, 'update'])->name('update');
        Route::post('/{id}/complete', [App\Http\Controllers\BookingController::class, 'complete'])->name('complete');
        Route::post('/{id}/cancel', [App\Http\Controllers\BookingController::class, 'cancel'])->name('cancel');
        Route::get('/{id}/swap-for-repair', [App\Http\Controllers\BookingController::class, 'showSwapForRepair'])->name('swap-for-repair');
        Route::post('/{id}/swap-for-repair', [App\Http\Controllers\BookingController::class, 'swapForRepair'])->name('swap-for-repair.store');
    });

    // Driver Mileage Reports
    Route::prefix('drivers/{driverId}/reports')->name('drivers.reports.')->group(function () {
        Route::get('/', [App\Http\Controllers\DriverMileageReportController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\DriverMileageReportController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\DriverMileageReportController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [App\Http\Controllers\DriverMileageReportController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\DriverMileageReportController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\DriverMileageReportController::class, 'destroy'])->name('destroy');
    });

    // Driver Ledger & Invoices
    Route::prefix('drivers/{driverId}/ledger')->name('drivers.ledger.')->group(function () {
        Route::get('/', [App\Http\Controllers\DriverLedgerController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\DriverLedgerController::class, 'create'])->name('create');
        Route::get('/auto-generate', [App\Http\Controllers\DriverLedgerController::class, 'autoGenerate'])->name('auto-generate');
        Route::post('/auto-generate', [App\Http\Controllers\DriverLedgerController::class, 'storeAutoGenerate'])->name('store-auto-generate');
        Route::post('/', [App\Http\Controllers\DriverLedgerController::class, 'store'])->name('store');
        Route::get('/{id}', [App\Http\Controllers\DriverLedgerController::class, 'show'])->name('show');
        Route::get('/{id}/print', [App\Http\Controllers\DriverLedgerController::class, 'print'])->name('print');
        Route::get('/{id}/edit', [App\Http\Controllers\DriverLedgerController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\DriverLedgerController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\DriverLedgerController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('drivers/{driverId}/invoices')->name('drivers.invoices.')->group(function () {
        Route::get('/create', [App\Http\Controllers\DriverInvoiceController::class, 'create'])->name('create');
        Route::get('/booking-info', [App\Http\Controllers\DriverInvoiceController::class, 'getBookingInfo'])->name('booking-info');
        Route::get('/create-sub/{parentInvoiceId}', [App\Http\Controllers\DriverInvoiceController::class, 'createSubInvoice'])->name('create-sub');
        Route::post('/', [App\Http\Controllers\DriverInvoiceController::class, 'store'])->name('store');
        Route::post('/auto-generate', [App\Http\Controllers\DriverInvoiceController::class, 'autoGenerate'])->name('auto-generate');
        Route::post('/{id}/right-off', [App\Http\Controllers\DriverInvoiceController::class, 'applyRightOff'])->name('right-off');
        Route::get('/{id}', [App\Http\Controllers\DriverInvoiceController::class, 'show'])->name('show');
        Route::get('/{id}/print', [App\Http\Controllers\DriverInvoiceController::class, 'print'])->name('print');
        Route::get('/{id}/edit', [App\Http\Controllers\DriverInvoiceController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\DriverInvoiceController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\DriverInvoiceController::class, 'destroy'])->name('destroy');
    });

    // Auto-generate invoices for all drivers
    Route::post('/invoices/auto-generate-all', [App\Http\Controllers\DriverInvoiceController::class, 'autoGenerateAll'])->name('invoices.auto-generate-all');

    // All Invoices Index
    Route::get('/invoices', [App\Http\Controllers\DriverInvoiceController::class, 'index'])->name('invoices.index');

    Route::prefix('drivers/{driverId}/payments')->name('drivers.payments.')->group(function () {
        Route::get('/', [App\Http\Controllers\DriverPaymentController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\DriverPaymentController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\DriverPaymentController::class, 'store'])->name('store');
        Route::get('/details/invoice', [App\Http\Controllers\DriverPaymentController::class, 'getInvoiceDetails'])->name('details.invoice');
        Route::post('/calculate-late-fee', [App\Http\Controllers\DriverPaymentController::class, 'calculateLateFee'])->name('calculate-late-fee');
        Route::get('/{id}', [App\Http\Controllers\DriverPaymentController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [App\Http\Controllers\DriverPaymentController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\DriverPaymentController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\DriverPaymentController::class, 'destroy'])->name('destroy');
    });

    // Drivers Weekly Reports
    Route::prefix('driver-weekly-reports')->name('driver-weekly-reports.')->group(function () {
        Route::get('/', [App\Http\Controllers\DriverWeeklyReportController::class, 'index'])->name('index');
    });

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', function () {
            return view('manager.reports.index');
        })->name('index');
    });

    // Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [App\Http\Controllers\SettingsController::class, 'index'])->name('index');
    });

    // Help
    Route::prefix('help')->name('help.')->group(function () {
        Route::get('/', [App\Http\Controllers\HelpController::class, 'index'])->name('index');
    });
});

/*
|--------------------------------------------------------------------------
| Employee Routes
|--------------------------------------------------------------------------
| Accessible by all authenticated users (admin, manager, employee)
*/
Route::middleware(['auth', 'role:admin,manager,employee'])->prefix('employee')->name('employee.')->group(function () {
    // Employee Dashboard
    Route::get('/', function () {
        return view('dashboard');
    })->name('dashboard');

    // Consolidated Ledger
    Route::prefix('ledger')->name('ledger.')->group(function () {
        Route::get('/consolidated', [App\Http\Controllers\ConsolidatedLedgerController::class, 'index'])->name('consolidated');
    });

    // Car Management
    Route::prefix('cars')->name('cars.')->group(function () {
        Route::get('/', [App\Http\Controllers\CarController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\CarController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\CarController::class, 'store'])->name('store');
        Route::get('/{id}', [App\Http\Controllers\CarController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [App\Http\Controllers\CarController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\CarController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\CarController::class, 'destroy'])->name('destroy');

        // Car Expenses
        Route::prefix('{carId}/expenses')->name('expenses.')->group(function () {
            Route::get('/', [App\Http\Controllers\CarExpenseController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\CarExpenseController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\CarExpenseController::class, 'store'])->name('store');
            Route::get('/{id}', [App\Http\Controllers\CarExpenseController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [App\Http\Controllers\CarExpenseController::class, 'edit'])->name('edit');
            Route::put('/{id}', [App\Http\Controllers\CarExpenseController::class, 'update'])->name('update');
            Route::delete('/{id}', [App\Http\Controllers\CarExpenseController::class, 'destroy'])->name('destroy');
        });
    });

    // Driver Management
    Route::prefix('drivers')->name('drivers.')->group(function () {
        Route::get('/', [App\Http\Controllers\DriverController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\DriverController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\DriverController::class, 'store'])->name('store');
        Route::get('/{id}', [App\Http\Controllers\DriverController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [App\Http\Controllers\DriverController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\DriverController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\DriverController::class, 'destroy'])->name('destroy');
    });

    // Booking Management (Limited)
    Route::prefix('bookings')->name('bookings.')->group(function () {
        Route::get('/', [App\Http\Controllers\BookingController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\BookingController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\BookingController::class, 'store'])->name('store');
        Route::get('/{id}', [App\Http\Controllers\BookingController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [App\Http\Controllers\BookingController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\BookingController::class, 'update'])->name('update');
        Route::post('/{id}/complete', [App\Http\Controllers\BookingController::class, 'complete'])->name('complete');
        Route::post('/{id}/cancel', [App\Http\Controllers\BookingController::class, 'cancel'])->name('cancel');
    });

    // Driver Mileage Reports
    Route::prefix('drivers/{driverId}/reports')->name('drivers.reports.')->group(function () {
        Route::get('/', [App\Http\Controllers\DriverMileageReportController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\DriverMileageReportController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\DriverMileageReportController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [App\Http\Controllers\DriverMileageReportController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\DriverMileageReportController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\DriverMileageReportController::class, 'destroy'])->name('destroy');
    });

    // Driver Ledger & Invoices
    Route::prefix('drivers/{driverId}/ledger')->name('drivers.ledger.')->group(function () {
        Route::get('/', [App\Http\Controllers\DriverLedgerController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\DriverLedgerController::class, 'create'])->name('create');
        Route::get('/auto-generate', [App\Http\Controllers\DriverLedgerController::class, 'autoGenerate'])->name('auto-generate');
        Route::post('/auto-generate', [App\Http\Controllers\DriverLedgerController::class, 'storeAutoGenerate'])->name('store-auto-generate');
        Route::post('/', [App\Http\Controllers\DriverLedgerController::class, 'store'])->name('store');
        Route::get('/{id}', [App\Http\Controllers\DriverLedgerController::class, 'show'])->name('show');
        Route::get('/{id}/print', [App\Http\Controllers\DriverLedgerController::class, 'print'])->name('print');
        Route::get('/{id}/edit', [App\Http\Controllers\DriverLedgerController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\DriverLedgerController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\DriverLedgerController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('drivers/{driverId}/invoices')->name('drivers.invoices.')->group(function () {
        Route::get('/create', [App\Http\Controllers\DriverInvoiceController::class, 'create'])->name('create');
        Route::get('/booking-info', [App\Http\Controllers\DriverInvoiceController::class, 'getBookingInfo'])->name('booking-info');
        Route::get('/create-sub/{parentInvoiceId}', [App\Http\Controllers\DriverInvoiceController::class, 'createSubInvoice'])->name('create-sub');
        Route::post('/', [App\Http\Controllers\DriverInvoiceController::class, 'store'])->name('store');
        Route::post('/auto-generate', [App\Http\Controllers\DriverInvoiceController::class, 'autoGenerate'])->name('auto-generate');
        Route::post('/{id}/right-off', [App\Http\Controllers\DriverInvoiceController::class, 'applyRightOff'])->name('right-off');
        Route::get('/{id}', [App\Http\Controllers\DriverInvoiceController::class, 'show'])->name('show');
        Route::get('/{id}/print', [App\Http\Controllers\DriverInvoiceController::class, 'print'])->name('print');
        Route::get('/{id}/edit', [App\Http\Controllers\DriverInvoiceController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\DriverInvoiceController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\DriverInvoiceController::class, 'destroy'])->name('destroy');
    });

    // Auto-generate invoices for all drivers
    Route::post('/invoices/auto-generate-all', [App\Http\Controllers\DriverInvoiceController::class, 'autoGenerateAll'])->name('invoices.auto-generate-all');

    // All Invoices Index
    Route::get('/invoices', [App\Http\Controllers\DriverInvoiceController::class, 'index'])->name('invoices.index');

    Route::prefix('drivers/{driverId}/payments')->name('drivers.payments.')->group(function () {
        Route::get('/', [App\Http\Controllers\DriverPaymentController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\DriverPaymentController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\DriverPaymentController::class, 'store'])->name('store');
        Route::get('/details/invoice', [App\Http\Controllers\DriverPaymentController::class, 'getInvoiceDetails'])->name('details.invoice');
        Route::post('/calculate-late-fee', [App\Http\Controllers\DriverPaymentController::class, 'calculateLateFee'])->name('calculate-late-fee');
        Route::get('/{id}', [App\Http\Controllers\DriverPaymentController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [App\Http\Controllers\DriverPaymentController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\DriverPaymentController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\DriverPaymentController::class, 'destroy'])->name('destroy');
    });

    // Drivers Weekly Reports
    Route::prefix('driver-weekly-reports')->name('driver-weekly-reports.')->group(function () {
        Route::get('/', [App\Http\Controllers\DriverWeeklyReportController::class, 'index'])->name('index');
    });

    // Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [App\Http\Controllers\SettingsController::class, 'index'])->name('index');
    });

    // Help
    Route::prefix('help')->name('help.')->group(function () {
        Route::get('/', [App\Http\Controllers\HelpController::class, 'index'])->name('index');
    });
});

/*
|--------------------------------------------------------------------------
| Common Routes (All Authenticated Users)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password.update');
});
Route::get('/test-log-mail', function () {
    \Mail::raw('This is a test email for logs', function ($message) {
        $message->to('test@example.com')
                ->subject('Test Log Mail');
    });
    return 'Mail attempted';
});