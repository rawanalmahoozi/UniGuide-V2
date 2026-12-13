<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\University;
use App\Models\UniversityApplication;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Admins approve or reject university sign-up requests. */
class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');
        $applications = UniversityApplication::with('university')
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()->paginate(20)->withQueryString();

        return view('manage.applications.index', compact('applications', 'status'));
    }

    public function show(UniversityApplication $application)
    {
        return view('manage.applications.show', ['app' => $application->load('university', 'reviewer')]);
    }

    public function approve(UniversityApplication $application)
    {
        abort_unless($application->status === 'pending', 422);

        if (User::where('email', $application->email)->exists()) {
            return back()->with('info', __('An account with this email already exists.'));
        }

        DB::transaction(function () use ($application) {
            // New university: create it now (its details can be completed later).
            $university = $application->university
                ?? University::create([
                    'name' => $application->university_name,
                    'type' => $application->type ?? 'private',
                    'website' => $application->website,
                ]);

            // The password was hashed when the form was submitted, so it is stored as-is.
            User::create([
                'name' => $application->contact_name,
                'email' => $application->email,
                'password' => $application->password,
                'role' => 'university',
                'university_id' => $university->id,
                'is_active' => true,
            ]);

            $application->fill([
                'university_id' => $university->id,
                'status' => 'approved',
                'reviewer_id' => auth()->id(),
                'reviewed_at' => now(),
            ])->save();

            ActivityLog::record('approved', "Approved sign-up for {$application->email} ({$university->name})", $application);
        });

        return redirect()->route('manage.applications.index')->with('success', __('Approved. The university can now sign in.'));
    }

    public function reject(Request $request, UniversityApplication $application)
    {
        abort_unless($application->status === 'pending', 422);
        $request->validate(['note' => 'required|string|max:1000']);

        $application->fill([
            'status' => 'rejected',
            'reviewer_id' => auth()->id(),
            'review_note' => $request->input('note'),
            'reviewed_at' => now(),
        ])->save();
        ActivityLog::record('rejected', "Rejected sign-up for {$application->email}", $application);

        return redirect()->route('manage.applications.index')->with('success', __('Sign-up request rejected.'));
    }
}
