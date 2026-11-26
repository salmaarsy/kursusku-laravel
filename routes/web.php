
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;

// Halaman Beranda
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// CRUD Course
Route::resource('courses', CourseController::class);

// CRUD Enrollment
Route::resource('enrollments', EnrollmentController::class)
    ->only(['index', 'create', 'store']);

// Cek Ketersediaan Kursi
Route::get('/courses/{course}/availability', function (int $course) {
    $availability = [
        1 => ['course' => 'Web Dasar', 'remaining' => 12],
        2 => ['course' => 'PHP Dasar', 'remaining' => 8],
        3 => ['course' => 'Laravel Dasar', 'remaining' => 4],
    ];

    abort_unless(isset($availability[$course]), 404);

    return response()->json($availability[$course]);
})->name('courses.availability');
