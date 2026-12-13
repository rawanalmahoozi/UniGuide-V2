<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Controller;
use App\Models\ChangeRequest;
use App\Models\Major;
use App\Models\Scholarship;
use App\Models\University;
use App\Models\UniversityApplication;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            // One list for both kinds of requests, newest first.
            $changes = ChangeRequest::pending()->with('university')->latest()->take(10)->get()
                ->map(fn ($cr) => [
                    'kind' => 'change',
                    'title' => __(ucfirst($cr->action)).' · '.$cr->label(),
                    'meta' => $cr->university->t('name').' · '.$cr->created_at->diffForHumans(),
                    'url' => route('manage.reviews.show', $cr),
                    'at' => $cr->created_at,
                ]);
            $signups = UniversityApplication::pending()->with('university')->latest()->take(10)->get()
                ->map(fn ($a) => [
                    'kind' => 'signup',
                    'title' => $a->universityLabel().' — '.$a->contact_name,
                    'meta' => $a->email.' · '.$a->created_at->diffForHumans(),
                    'url' => route('manage.applications.show', $a),
                    'at' => $a->created_at,
                ]);

            return view('manage.dashboard-admin', [
                'stats' => [
                    'pending' => ChangeRequest::pending()->count() + UniversityApplication::pending()->count(),
                    'universities' => University::count(),
                    'majors' => Major::count(),
                    'scholarships' => Scholarship::where('is_active', true)->count(),
                ],
                'attention' => $changes->concat($signups)->sortByDesc('at')->take(8)->values(),
            ]);
        }

        $university = $user->university;
        abort_unless($university, 403, __('Your account is not linked to a university yet. Please contact a UniGuide administrator.'));

        return view('manage.dashboard-university', [
            'university' => $university->loadCount(['colleges', 'majors']),
            'coverage' => $this->coverage($university->id)->first(),
            'requests' => ChangeRequest::where('university_id', $university->id)->with('user')->latest()->take(8)->get(),
            'pendingCount' => ChangeRequest::pending()->where('university_id', $university->id)->count(),
        ]);
    }

    /**
     * How complete each university's data is: how many majors have a description.
     * Helps admins see where information is still missing.
     */
    public static function coverage(?int $universityId = null)
    {
        return University::query()
            ->when($universityId, fn ($q) => $q->where('id', $universityId))
            ->withCount([
                'majors',
                'majors as described_count' => fn ($q) => $q->whereNotNull('description')->where('description', '!=', ''),
            ])
            ->orderBy('name')
            ->get()
            ->map(function ($u) {
                $u->coverage = $u->majors_count ? round($u->described_count / $u->majors_count * 100) : 0;

                return $u;
            });
    }
}
