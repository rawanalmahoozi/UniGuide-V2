<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Scholarship;
use Illuminate\Http\Request;

/** Scholarships are not owned by one university, so admins manage them directly. */
class ScholarshipController extends Controller
{
    public function index()
    {
        return view('manage.scholarships.index', ['scholarships' => Scholarship::orderByDesc('is_active')->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('manage.scholarships.form', ['scholarship' => new Scholarship(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $s = Scholarship::create($this->validated($request));
        ActivityLog::record('created', "Created scholarship \"{$s->name}\"", $s);

        return redirect()->route('manage.scholarships.index')->with('success', __('Scholarship saved.'));
    }

    public function edit(Scholarship $scholarship)
    {
        return view('manage.scholarships.form', compact('scholarship'));
    }

    public function update(Request $request, Scholarship $scholarship)
    {
        $scholarship->update($this->validated($request));
        ActivityLog::record('updated', "Updated scholarship \"{$scholarship->name}\"", $scholarship);

        return redirect()->route('manage.scholarships.index')->with('success', __('Scholarship saved.'));
    }

    public function destroy(Scholarship $scholarship)
    {
        ActivityLog::record('deleted', "Deleted scholarship \"{$scholarship->name}\"", $scholarship);
        $scholarship->delete();

        return redirect()->route('manage.scholarships.index')->with('success', __('Scholarship deleted.'));
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'name_ar' => 'nullable|string|max:255',
            'provider' => 'nullable|string|max:255',
            'min_gpa' => 'required|numeric|min:0|max:100',
            'description' => 'nullable|string|max:5000',
            'description_ar' => 'nullable|string|max:5000',
            'website' => 'nullable|url|max:255',
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
