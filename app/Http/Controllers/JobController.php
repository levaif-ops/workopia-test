<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\Job;

class JobController extends Controller
{
    use AuthorizesRequests;
    // @desc Show all jobs
    // @route GET /jobs
    public function index(): View
    {
        $jobs = Job::latest()->paginate(9);
        return view('jobs.index')->with('jobs', $jobs);
    }

    // @desc Show create job form
    // @route GET /jobs/create
    public function create()
    {
        // if(!Auth::check()) {
        //     return redirect()->route('login');
        // }
        return view('jobs.create');
    }

    // @desc Show a single job
    // @route GET /jobs/{job}
    public function show(Job $job): View
    {
        // For demonstration, we'll just return the job ID.
        return view('jobs.show')->with('job', $job);
    }

    // @desc Show edit job form
    // @route GET /jobs/{job}/edit
    public function edit(Job $job): View
    {
        // Check if user is authorized to edit the job
        $this->authorize('update', $job);
        return view('jobs.edit')->with('job', $job);
    }

    // @desc Update a job
    // @route PUT /jobs/{job}
    public function update(Request $request, Job $job): RedirectResponse
    {
        // Check if user is authorized to update the job
        $this->authorize('update', $job);

        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'salary' => 'required|integer',
            'tags' => 'nullable|string',
            'job_type' => 'required|string',
            'remote' => 'required|boolean',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'zipcode' => 'nullable|string',
            'contact_phone' => 'nullable|string',
            'contact_email' => 'required|email',
            'company_name' => 'required|string',
            'company_description' => 'nullable|string',
            'company_logo' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'company_website' => 'nullable|url',
        ]);

        // Check for image
        if ($request->hasFile('company_logo')) {
            Storage::delete('public/logos/' . basename($job->company_logo));
            $path = $request->file('company_logo')->store('logos', 'public');
            $validatedData['company_logo'] = $path;
        }

        $job->update($validatedData);

        return redirect()->route('jobs.index')->with('success', 'Job updated successfully!');

        // return redirect()->route('jobs.index')->with('success', 'Job updated successfully!');
    }

    // @desc Store a new job
    // @route POST /jobs
    public function store(Request $request): RedirectResponse
    {
        // Here you would typically validate the request and save the new job to the database.
        // For demonstration, we'll just return the submitted data.
        // dd($request->file('company_logo'));

        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'salary' => 'required|integer',
            'tags' => 'nullable|string',
            'job_type' => 'required|string',
            'remote' => 'required|boolean',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'zipcode' => 'nullable|string',
            'contact_phone' => 'nullable|string',
            'contact_email' => 'required|email',
            'company_name' => 'required|string',
            'company_description' => 'nullable|string',
            'company_logo' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'company_website' => 'nullable|url',
        ]);

        // Hardcoded user iD

        /** @disreguard P1013 */
        $user_data = Auth::user();
        $validatedData['user_id'] = $user_data->id;
        // $validatedData['user_id'] = auth()->user()->id;

        // Check for image

        if ($request->hasFile('company_logo')) {
            $path = $request->file('company_logo')->store('logos', 'public');
            $validatedData['company_logo'] = $path;
        }

        Job::create($validatedData);

        return redirect()->route('jobs.index')->with('success', 'Job created successfully!');
    }
    
    // @desc Delete a job
    // @route DELETE /jobs/{job}
    public function destroy(Job $job): RedirectResponse
    {
        // Check if user is authorized to delete the job
        $this->authorize('delete', $job);
        // If logo, then delete it
        if($job->company_logo) {
            Storage::delete('public/logos/' . basename($job->company_logo));
        }
        $job->delete();

        // Check if request came from dashboard, if so redirect to dashboard, else redirect to jobs index
        if (request()->query('from') === 'dashboard') {
            return redirect()->route('dashboard')->with('success', 'Job deleted successfully!');
        }

        return redirect()->route('jobs.index')->with('success', 'Job deleted successfully!');
    }   

    // @desc Search for jobs
    // @route GET /jobs/search
    public function search(Request $request): View
    {
        $keywords = strtolower($request->input('keywords'));        
        $location = strtolower($request->input('location'));

        $query = Job::query();

        if ($keywords) {
            $query->where(function ($q) use ($keywords) {
                $q->whereRaw('LOWER(title) LIKE ?', ["%{$keywords}%"])
                    ->orWhereRaw('LOWER(description) LIKE ?', ["%{$keywords}%"])
                    ->orWhereRaw('LOWER(tags) LIKE ?', ["%{$keywords}%"]);
            });
        }

        if ($location) {
            $query->where(function ($q) use ($location) {
                $q->whereRaw('LOWER(city) LIKE ?', ["%{$location}%"])
                    ->orWhereRaw('LOWER(state) LIKE ?', ["%{$location}%"])
                    ->orWhereRaw('LOWER(address) LIKE ?', ["%{$location}%"])
                    ->orWhereRaw('LOWER(zipcode) LIKE ?', ["%{$location}%"]);
            });
        }

        $jobs = $query->paginate(12);

        return view('jobs.index')->with('jobs', $jobs);
    }
}

