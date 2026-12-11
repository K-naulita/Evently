<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{HomeController, EventController, AuthController, BookingController, OrganizerController, PaymentController, ETicketController, CheckInController, AdminController, OrganizerRegistrationController};

Route::get('/', [HomeController::class, 'index']);
Route::get('/events', [EventController::class, 'index']);
Route::get('/events/{slug}', [EventController::class, 'show']);

Route::middleware('guest')->group(function () {
    Route::get('/login', fn () => view('auth.login'))->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', fn () => view('auth.register'));
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

// Organizer juga boleh membeli tiket, jadi customer yang mendaftar organizer tidak kehilangan tiketnya.
Route::middleware(['auth', 'role:customer,organizer'])->prefix('customer')->group(function () {
    Route::get('dashboard', [BookingController::class, 'dashboard'])->name('customer.dashboard');
    Route::post('bookings', [BookingController::class, 'store'])->middleware('throttle:10,1')->name('bookings.store');
    Route::get('checkout/{code}', [BookingController::class, 'checkout'])->name('checkout.show');
    Route::post('checkout/{code}', [BookingController::class, 'finalize'])->middleware('throttle:10,1')->name('checkout.finalize');
    Route::get('pay/{code}', [PaymentController::class, 'show'])->name('payments.show');
    Route::post('pay/{code}/simulate', [PaymentController::class, 'simulatePaid'])->middleware('throttle:10,1')->name('payments.simulate');
    Route::get('tickets', [ETicketController::class, 'index'])->name('tickets.index');
    Route::get('tickets/{code}/pdf', [ETicketController::class, 'pdf'])->name('tickets.pdf');
});

Route::get('/organizer/register', [OrganizerRegistrationController::class, 'create'])->name('organizer.register');
Route::post('/organizer/register', [OrganizerRegistrationController::class, 'store'])->middleware('throttle:10,1')->name('organizer.register.store');

Route::middleware(['auth', 'role:organizer'])->prefix('organizer')->group(function () {
    Route::get('dashboard', [OrganizerController::class, 'dashboard'])->name('organizer.dashboard');
    Route::get('events/create', [OrganizerController::class, 'create'])->name('organizer.events.create');
    Route::post('events', [OrganizerController::class, 'store'])->name('organizer.events.store');
    Route::get('events/{id}/attendees', [OrganizerController::class, 'attendees'])->name('organizer.attendees');
    Route::get('events/{id}/attendees/export', [OrganizerController::class, 'exportAttendees'])->name('organizer.attendees.export');
    Route::get('events/{id}/staff', [OrganizerController::class, 'staff'])->name('organizer.staff');
    Route::post('events/{id}/staff', [OrganizerController::class, 'addStaff'])->name('organizer.staff.add');
    Route::delete('events/{id}/staff/{staffId}', [OrganizerController::class, 'removeStaff'])->name('organizer.staff.remove');
});

// Scanner: panitia (acara yang ditugaskan), organizer (acara miliknya), admin (semua).
Route::middleware(['auth', 'role:staff,organizer,admin'])->prefix('checkin')->group(function () {
    Route::get('/', [CheckInController::class, 'index'])->name('checkin.index');
    Route::post('validate', [CheckInController::class, 'validateTicket'])->middleware('throttle:120,1')->name('checkin.validate');
    Route::get('history', [CheckInController::class, 'history'])->name('checkin.history');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('review', [AdminController::class, 'review'])->name('review');
    Route::get('organizers/{organizer}/legal-doc', [AdminController::class, 'legalDoc'])->name('organizers.legal');
    Route::post('organizers/{organizer}/verify', [AdminController::class, 'verifyOrganizer'])->name('organizers.verify');
    Route::post('events/{event}/review', [AdminController::class, 'reviewEvent'])->name('events.review');
    Route::get('users', [AdminController::class, 'users'])->name('users');
    Route::post('users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::post('users/{user}/toggle', [AdminController::class, 'toggleUser'])->name('users.toggle');
    Route::get('categories', [AdminController::class, 'categories'])->name('categories');
    Route::post('categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('categories/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('categories/{category}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');
    Route::get('bookings', [AdminController::class, 'bookings'])->name('bookings');
    Route::post('bookings/{booking}/cancel', [AdminController::class, 'cancelBooking'])->name('bookings.cancel');
});
