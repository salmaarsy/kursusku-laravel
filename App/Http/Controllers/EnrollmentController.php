<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EnrollmentController extends Controller
{
    // Form enrollment internal untuk staff yang sudah login.
    public function create()
    {
        $participants = Participant::orderBy('name')->get();
        $courses = Course::orderBy('name')->get();
        return view('enrollments.create', compact('participants', 'courses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'participant_id' => ['required', 'exists:participants,id'],
            'course_id' => [
                'required', 'exists:courses,id',
                Rule::unique('enrollments', 'course_id')->where(fn ($q) =>
                    $q->where('participant_id', $request->participant_id)),
            ],
        ], [
            'course_id.unique' => 'Participant ini sudah terdaftar pada course tersebut.',
        ]);

        $course = Course::findOrFail($data['course_id']);
        if ($course->status !== 'open') {
            return back()->withErrors(['course_id' => 'Pendaftaran hanya tersedia untuk kursus berstatus Open.'])->withInput();
        }

        $data['status'] = 'registered';
        Enrollment::create($data);
        return redirect()->route('enrollments.create')->with('success', 'Enrollment berhasil disimpan.');
    }

    public function index()
    {
        $enrollments = Enrollment::with(['participant', 'course'])->latest()->get();
        return view('enrollments.index', compact('enrollments'));
    }

    // Halaman pendaftaran pengunjung tanpa login.
    public function publicCreate()
    {
        $courses = Course::where('status', 'open')->where('quota', '>', 0)->orderBy('name')->get();
        return view('enrollments.public', compact('courses'));
    }

    public function publicStore(Request $request)
    {
        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['nullable', 'string', 'max:20'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'course_id.required' => 'Silakan pilih kursus.',
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $course = Course::whereKey($data['course_id'])->firstOrFail();
        if ($course->status !== 'open') {
            return back()->withErrors(['course_id' => 'Kursus ini sedang tidak menerima pendaftaran.'])->withInput();
        }
        if ($course->enrollments()->count() >= $course->quota) {
            return back()->withErrors(['course_id' => 'Kuota kursus sudah penuh.'])->withInput();
        }

        $participant = Participant::where('email', $data['email'])->first();
        if ($participant && $participant->enrollments()->where('course_id', $course->id)->exists()) {
            return back()->withErrors(['email' => 'Email ini sudah terdaftar pada kursus yang dipilih.'])->withInput();
        }

        DB::transaction(function () use ($data, $course, &$participant) {
            $participant = Participant::firstOrCreate(
                ['email' => $data['email']],
                ['name' => $data['name'], 'phone' => $data['phone'] ?? null]
            );

            // Data peserta lama tetap digunakan; foto baru boleh memperbarui foto profil.
            if (!empty($data['phone']) && !$participant->phone) {
                $participant->phone = $data['phone'];
            }
            if (request()->hasFile('photo')) {
                $participant->photo = request()->file('photo')->store('participants', 'public');
            }
            $participant->save();

            Enrollment::create([
                'participant_id' => $participant->id,
                'course_id' => $course->id,
                'status' => 'registered',
            ]);
        });

        return redirect()->route('public-registration.create')
            ->with('success', 'Pendaftaran berhasil! Data peserta dan kursus telah tersimpan.');
    }
}
