<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\User;
use Illuminate\Support\Facades\Redirect;
use Symfony\Component\HttpFoundation\RedirectResponse;

class BookmarkController extends Controller
{
    // @desc Get all users bookmarks
    // @route GET /bookmarks    
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();

        $bookmarks = $user->bookmarkedJobs()->orderBy('job_user_bookmarks.created_at', 'desc')->paginate(9);

        return view('jobs.bookmarked')->with('bookmarks', $bookmarks);
    }

    // @desc Add a bookmark
    // @route POST /bookmarks/{job}
    public function store(Request $request, $jobId): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        // Check if the job is already bookmarked
        if ($user->bookmarkedJobs()->where('job_id', $jobId)->exists()) {
            return back()->with('status', 'Job is already bookmarked.');
        }

        // create new bookmark
        $user->bookmarkedJobs()->attach($jobId);

        return back()->with('success', 'Job bookmarked successfully!');
    }

    // @desc Remove a bookmark
    // @route DELETE /bookmarks/{job}
    public function destroy(Request $request, $jobId): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        // Check if the job is bookmarked
        if (!$user->bookmarkedJobs()->where('job_id', $jobId)->exists()) {
            return back()->with('error', 'Job is not bookmarked.');
        }

        $user->bookmarkedJobs()->detach($jobId);

        return back()->with('success', 'Job removed from bookmarks successfully!');
    }
}   