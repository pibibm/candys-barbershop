<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Barber;
use App\Models\Booking;
use App\Models\Shift;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\AdminBarberController;
use App\Http\Controllers\Admin\AdminServiceController;
use App\Http\Controllers\Admin\AdminShiftController;
use App\Http\Controllers\Admin\AdminCustomerController;
use App\Http\Controllers\Admin\AdminFinanceController;
use App\Http\Controllers\Admin\AdminReportController;


// ==========================
// HALAMAN HOME
// ==========================

Route::get('/', function () {
    return view('home');
});

// ==========================
// HALAMAN LAYANAN
// ==========================

Route::get('/layanan', function () {
    $services = Service::all();

    return view('layanan', compact('services'));
});

// ==========================
// HALAMAN BARBER
// ==========================

Route::get('/barber', function () {
    $barbers = Barber::all();

    return view('barber', compact('barbers'));
});

// ==========================
// BOOKING
// ==========================

Route::get('/booking', function () {
    $services = Service::all();
    $barbers  = Barber::all();
    $shifts   = Shift::whereDate('shift_date', '>=', now()->toDateString())
        ->get()
        ->mapWithKeys(fn ($s) => [$s->barber_id . '_' . $s->shift_date => $s->shift_type]);

    return view('booking', compact('services', 'barbers', 'shifts'));
});

Route::post('/booking', function (Request $request) {

    if (!Auth::check()) {
        return redirect('/login')
            ->with('error', 'Silakan Login terlebih dahulu untuk melakukan booking.');
    }

    $request->validate([
        'customer_name' => 'required|string|max:255',
        'service_id'    => 'required|exists:services,id',
        'barber_id'     => 'required|exists:barbers,id',
        'booking_date'  => 'required|date|after_or_equal:today',
        'booking_time'  => 'required|in:10:00,11:00,12:00,13:00,14:00,15:00,16:00,17:00,18:00,19:00',
    ], [
        'customer_name.required' => 'Nama pelanggan wajib diisi.',
        'service_id.required'    => 'Silakan pilih layanan terlebih dahulu.',
        'barber_id.required'     => 'Silakan pilih barber terlebih dahulu.',
        'booking_date.required'  => 'Tanggal booking wajib dipilih.',
        'booking_time.required'  => 'Jam booking wajib dipilih.',
    ]);

    $cekShift = Shift::cekKetersediaan(
        $request->barber_id,
        $request->booking_date,
        $request->booking_time
    );

    if (!$cekShift['valid']) {
        return back()
            ->withInput()
            ->with('error', $cekShift['message'])
            ->withErrors(['booking_time' => $cekShift['message']]);
    }

    $jadwalBentrok = Booking::where('barber_id', $request->barber_id)
        ->whereDate('booking_date', $request->booking_date)
        ->where('booking_time', $request->booking_time)
        ->whereIn('status', ['pending', 'confirmed'])
        ->exists();

    if ($jadwalBentrok) {
        $pesanBentrok = 'Barber sudah memiliki booking pada jam tersebut. Silakan pilih jam atau barber lain.';
        return back()
            ->withInput()
            ->with('error', $pesanBentrok)
            ->withErrors(['booking_time' => $pesanBentrok]);
    }

    $booking = Booking::create([
        'user_id'       => Auth::id(),
        'customer_name' => $request->customer_name,
        'service_id'    => $request->service_id,
        'barber_id'     => $request->barber_id,
        'booking_date'  => $request->booking_date,
        'booking_time'  => $request->booking_time,
        'status'        => 'pending',
    ]);

    session(['booking_id' => $booking->id]);

    return redirect('/my-booking')
        ->with('success', 'Booking berhasil dibuat! Silakan lanjutkan ke pembayaran.');
});

// ==========================
// LOGIN
// ==========================

Route::get('/login', function () {
    return view('login');
});

Route::post('/login', function (Request $request) {

    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        return redirect('/')
            ->with('success', 'Login berhasil! Selamat datang kembali.');
    }

    return back()
        ->withErrors([
            'email' => 'Email atau password salah.'
        ])
        ->onlyInput('email');
});

// ==========================
// LOGOUT
// ==========================

Route::post('/logout', function (Request $request) {

    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/')
        ->with('success', 'Kamu berhasil Logout.');
});

// ==========================
// REGISTER
// ==========================

Route::get('/register', function () {
    return view('register');
});

Route::post('/register', function (Request $request) {

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8|confirmed',
    ]);

    $user = \App\Models\User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => $request->password,
    ]);

    Auth::login($user);

    return redirect('/')
        ->with('success', 'Registrasi berhasil! Selamat datang di Candy\'s Barbershop.');
});

// ==========================
// MY BOOKING
// ==========================

Route::get('/my-booking', function () {

    if (!Auth::check()) {
        return redirect('/login')
            ->with('error', 'Silakan Login untuk melihat booking Anda.');
    }

    $bookings = Booking::with(['service', 'barber'])
        ->where('user_id', Auth::id())
        ->latest()
        ->get();

    return view('my-booking', compact('bookings'));
});

// ==========================
// PEMBAYARAN
// ==========================

Route::get('/payment/{booking}', function (Booking $booking) {

    if (!Auth::check()) {
        return redirect('/login')
            ->with('error', 'Silakan Login terlebih dahulu.');
    }

    if ($booking->user_id !== Auth::id()) {
        abort(403, 'Kamu tidak memiliki akses ke booking ini.');
    }

    $booking->load(['service', 'barber']);

    return view('payment', compact('booking'));
});

// Membuat Snap Token
Route::post(
    '/payment/{booking}/snap-token',
    [PaymentController::class, 'createSnapToken']
);

// Mengecek status pembayaran
Route::get(
    '/payment/{booking}/check',
    [PaymentController::class, 'checkPayment']
);

// Notifikasi pembayaran dari Midtrans
Route::post(
    '/midtrans/notification',
    [PaymentController::class, 'notification']
);

// ==========================
// ADMIN DASHBOARD
// ==========================

Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [AdminDashboardController::class, 'index'])
        ->name('dashboard');

    Route::patch('bookings/{booking}/status', [AdminBookingController::class, 'update'])
        ->name('bookings.status');

    Route::resource('bookings', AdminBookingController::class)
        ->only(['index']);

    Route::resource('barbers', AdminBarberController::class)
        ->except(['create', 'show', 'edit']);

    Route::resource('services', AdminServiceController::class)
        ->except(['create', 'show', 'edit']);

    Route::resource('shifts', AdminShiftController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::resource('customers', AdminCustomerController::class)
        ->only(['index', 'show']);

    Route::resource('finances', AdminFinanceController::class)
        ->only(['index', 'update']);

    Route::resource('reports', AdminReportController::class)
        ->only(['index']);

});