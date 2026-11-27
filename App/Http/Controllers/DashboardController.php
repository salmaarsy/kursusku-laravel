<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $stats = [
            'Course'      => Course::count(),
            'Participant' => Participant::count(),
            'Enrollment'  => Enrollment::count(),
            'User'        => User::count(),
        ];

        return view('dashboard', compact('user', 'stats'));
    }
}
