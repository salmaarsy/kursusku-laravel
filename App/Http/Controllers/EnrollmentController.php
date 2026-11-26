<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnrollmentController extends Controller
{
    // Menampilkan formulir tambah enrollment
    public function create()
    {
        $participants = Participant::all();
        $courses = Course::all();

        return view('enrollments.create', compact(
            'participants',
            'courses'
        ));
    }

    // Menyimpan enrollment
    public function store(Request $request)
    {
        $data = $request->validate([
            'participant_id' => [
                'required',
                'exists:participants,id',
                [
    'course_id.unique' =>
        'Participant ini sudah terdaftar pada course tersebut.',
]
            ],

            'course_id' => [
                'required',
                'exists:courses,id',
                Rule::unique('enrollments', 'course_id')
                    ->where(function ($query) use ($request) {
                        return $query->where(
                            'participant_id',
                            $request->participant_id
                        );
                        
                    }),
            ],
        ]);

        $data['status'] = 'registered';

        Enrollment::create($data);

        return redirect()
            ->route('enrollments.create')
            ->with('success', 'Enrollment berhasil disimpan.');
    }
    public function index()
{
    $enrollments = Enrollment::with(['participant', 'course'])
        ->latest()
        ->get();

    return view('enrollments.index', compact('enrollments'));
}
}
