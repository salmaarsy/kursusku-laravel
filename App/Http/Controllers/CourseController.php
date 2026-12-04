<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Menampilkan daftar kursus.
     */
    public function index(Request $request)
    {
        // Mengambil kata pencarian
        $search = trim((string) $request->query('q'));

        // Mengambil status filter
        $status = trim((string) $request->query('status'));

        // Status yang diperbolehkan
        $allowedStatuses = ['open', 'closed', 'draft'];

        // Mengatur status agar hanya menerima nilai yang valid
        if (!in_array($status, $allowedStatuses, true)) {
            $status = '';
        }

        // Membuat query Course
        $courses = Course::query()

            // Search berdasarkan kode atau nama kursus
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                      ->orWhere('name', 'like', "%{$search}%");
                });
            })

            // Filter berdasarkan status
            ->when($status !== '', function ($query) use ($status) {
                $query->where('status', $status);
            })

            // Urutkan berdasarkan nama kursus
            ->orderBy('name')

            // Maksimal 10 data setiap halaman
            ->paginate(10)

            // Mempertahankan pencarian dan filter
            ->withQueryString();

        return view('courses.index', compact(
            'courses',
            'search',
            'status'
        ));
    }

    /**
     * Menampilkan formulir tambah kursus.
     */
    public function create()
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        return view('courses.create');
    }

    /**
     * Menyimpan kursus baru.
     */
    public function store(StoreCourseRequest $request)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        Course::create($request->validated());

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail kursus.
     */
    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    /**
     * Menampilkan formulir edit kursus.
     */
    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    /**
     * Memperbarui data kursus.
     */
    public function update(UpdateCourseRequest $request, Course $course)
    {
        $course->update($request->validated());

        return to_route('courses.show', $course)
            ->with('success', 'Kursus berhasil diperbarui.');
    }

    /**
     * Menghapus data kursus.
     */
    public function destroy(Course $course)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        $course->delete();

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil dihapus.');
    }
}
