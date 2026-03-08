<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class Dashboardcontroller extends Controller
{
    //@desc Show dashboard
    //@route GET /dashboard
    public function index(): View
    {
        // Get the authenticated user
        $user = Auth::user();

        // Get the user listings
        $jobs = Job::where('user_id', $user->id)->with('applicants')->get();

        return view('dashboard.index', compact('user', 'jobs'));       
    }
}
