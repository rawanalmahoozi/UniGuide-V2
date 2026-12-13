<?php

namespace App\Http\Controllers\Manage;

use App\Models\ChangeRequest;
use App\Models\University;
use Illuminate\Http\Request;

class UniversityController extends ManageController
{
    public function index()
    {
        $user = auth()->user();
        if (! $user->isAdmin()) {
            return redirect()->route('manage.universities.edit', $user->university);
        }

        $universities = University::withCount(['colleges', 'majors',
            'changeRequests as pending_count' => fn ($q) => $q->where('status', 'pending')])
            ->orderBy('name')->get();

        return view('manage.universities.index', compact('universities'));
    }

    public function create()
    {
        return view('manage.universities.form', ['university' => new University(['type' => 'private'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, null);
        $data['image'] = $this->storeImage($request) ?? null;
        $university = University::create($data + ['verified_at' => now()]);
        \App\Models\ActivityLog::record('created', "Created university \"{$university->name}\"", $university);

        return redirect()->route('manage.universities.edit', $university)->with('success', __('University created.'));
    }

    public function edit(University $university)
    {
        $this->authorizeUniversity($university);
        $university->load(['colleges' => fn ($q) => $q->with(['majors' => fn ($m) => $m->orderBy('name')])->orderBy('name')]);

        $pending = ChangeRequest::pending()->where('university_id', $university->id)->latest()->get();

        return view('manage.universities.edit', compact('university', 'pending'));
    }

    public function update(Request $request, University $university)
    {
        $this->authorizeUniversity($university);
        $data = $this->validated($request, $university);

        if (auth()->user()->isAdmin() && ($image = $this->storeImage($request))) {
            $data['image'] = $image;
        }

        $result = $this->changes->submit(auth()->user(), $university, 'University', $university, 'update', $data);

        return $this->done($result, 'manage.universities.edit', $university);
    }

    private function validated(Request $request, ?University $university): array
    {
        $rules = [
            'name_ar' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'overview' => 'nullable|string|max:5000',
            'overview_ar' => 'nullable|string|max:5000',
            'requirements' => 'nullable|string|max:5000',
            'requirements_ar' => 'nullable|string|max:5000',
            'University_fees' => 'nullable|string|max:5000',
            'fees_ar' => 'nullable|string|max:5000',
            'available_scholarships' => 'nullable|string|max:5000',
            'scholarships_ar' => 'nullable|string|max:5000',
        ];

        // Only admins can change the name, type and picture.
        if (auth()->user()->isAdmin()) {
            $rules += [
                'name' => 'required|string|max:255|unique:universities,name'.($university ? ','.$university->id : ''),
                'type' => 'required|in:public,private',
                'image_file' => 'nullable|image|max:2048',
            ];
        }

        $data = $request->validate($rules);
        unset($data['image_file']);

        return $data;
    }

    private function storeImage(Request $request): ?string
    {
        if (! $request->hasFile('image_file')) {
            return null;
        }
        $name = uniqid('uni_').'.'.$request->file('image_file')->extension();
        $request->file('image_file')->move(public_path('images/uploads'), $name);

        return 'images/uploads/'.$name;
    }
}
