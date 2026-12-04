
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ProfileController;


// ==========================================
// HALAMAN BERANDA
// ==========================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');


// Pendaftaran publik: dapat diakses tanpa login
Route::get('/pendaftaran-publik', [EnrollmentController::class, 'publicCreate'])
    ->name('public-registration.create');
Route::post('/pendaftaran-publik', [EnrollmentController::class, 'publicStore'])
    ->name('public-registration.store');

// Data operasional hanya untuk Admin dan Operator
Route::middleware(['auth', 'role:admin,operator'])->group(function () {
    Route::resource('courses', CourseController::class);
    Route::resource('enrollments', EnrollmentController::class)
        ->only(['index', 'create', 'store']);
});


// ==========================================
// CEK KETERSEDIAAN KURSI
// ==========================================

Route::get('/courses/{course}/availability', function (int $course) {

    $availability = [
        1 => ['course' => 'Web Dasar', 'remaining' => 12],
        2 => ['course' => 'PHP Dasar', 'remaining' => 8],
        3 => ['course' => 'Laravel Dasar', 'remaining' => 4],
    ];

    abort_unless(isset($availability[$course]), 404);

    return response()->json($availability[$course]);

})->name('courses.availability');


// ==========================================
// AUTENTIKASI LOGIN
// ==========================================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ==========================================
// LUPA PASSWORD
// ==========================================

Route::get('/forgot-password', [
    ForgotPasswordController::class,
    'showForgot'
])->name('password.request');

Route::post('/forgot-password', [
    ForgotPasswordController::class,
    'sendResetLink'
])->name('password.email');


// ==========================================
// HALAMAN KHUSUS PENGGUNA LOGIN
// ==========================================

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {

        return view('dashboard', [
            'user' => auth()->user()
        ]);

    })->name('dashboard');


    // ======================================
    // PROFIL PENGGUNA
    // ======================================

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});
