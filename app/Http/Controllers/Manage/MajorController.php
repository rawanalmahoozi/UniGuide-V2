<?php

namespace App\Http\Controllers\Manage;

use App\Models\Major;
use App\Models\University;
use Illuminate\Http\Request;

class MajorController extends ManageController
{
    public function create(Request $request, University $university)
    {
        $this->authorizeUniversity($university);
        $major = new Major(['college_id' => $request->query('college')]);

        return view('manage.majors.form', ['university' => $university->load('colleges'), 'major' => $major]);
    }

    public function store(Request $request, University $university)
    {
        $this->authorizeUniversity($university);
        $data = $this->validated($request, $university);
        $result = $this->changes->submit(auth()->user(), $university, 'Major', null, 'create', $data);

        return $this->done($result, 'manage.universities.edit', $university);
    }

    public function edit(Major $major)
    {
        $university = $major->college->university;
        $this->authorizeUniversity($university);

        return view('manage.majors.form', ['university' => $university->load('colleges'), 'major' => $major]);
    }

    public function update(Request $request, Major $major)
    {
        $university = $major->college->university;
        $this->authorizeUniversity($university);
        $data = $this->validated($request, $university);
        $result = $this->changes->submit(auth()->user(), $university, 'Major', $major, 'update', $data);

        return $this->done($result, 'manage.universities.edit', $university);
    }

    public function destroy(Major $major)
    {
        $university = $major->college->university;
        $this->authorizeUniversity($university);
        $result = $this->changes->submit(auth()->user(), $university, 'Major', $major, 'delete');

        return $this->done($result, 'manage.universities.edit', $university);
    }

    /**
     * The form uses plain textareas: list fields take one item per line and the
     * study plan takes "Year 1: ..." per line. They are converted to the same
     * JSON structure the seeders use.
     */
    private function validated(Request $request, University $university): array
    {
        $v = $request->validate([
            'college_id' => 'required|in:'.$university->colleges->pluck('id')->implode(','),
            'name' => 'required|string|max:255',
            'name_ar' => 'nullable|string|max:255',
            'duration' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:8000',
            'description_ar' => 'nullable|string|max:8000',
            'study_plan' => 'nullable|string|max:8000',
            'teaching_methods' => 'nullable|string|max:4000',
            'assessment_methods' => 'nullable|string|max:4000',
            'skills' => 'nullable|string|max:4000',
            'careers' => 'nullable|string|max:4000',
            // Explanatory video: MP4/WebM, up to 100 MB (PHP's upload limit must allow it, see CHANGES.md).
            'video_file' => 'nullable|file|mimetypes:video/mp4,video/webm,video/quicktime|max:102400',
            'remove_video' => 'nullable|boolean',
        ]);

        $data = [
            'college_id' => (int) $v['college_id'],
            'name' => $v['name'],
            'name_ar' => $v['name_ar'] ?? null,
            'duration' => $v['duration'] ?? null,
            'description' => $v['description'] ?? null,
            'description_ar' => $v['description_ar'] ?? null,
            'Study_Plan' => $this->plan($v['study_plan'] ?? null),
            'Teaching_Methods' => $this->lines($v['teaching_methods'] ?? null),
            'Assessment_Methods' => $this->lines($v['assessment_methods'] ?? null),
            'Skills' => $this->lines($v['skills'] ?? null),
            'Career_Opportunities' => $this->lines($v['careers'] ?? null),
        ];

        // Only touch the video when a new one is uploaded or removal is ticked.
        if ($request->hasFile('video_file')) {
            $data['video_link'] = $this->storeVideo($request);
        } elseif ($request->boolean('remove_video')) {
            $data['video_link'] = null;
        }

        return $data;
    }

    /** Saves the video in public/Videos/uploads and returns the path used by asset(). */
    private function storeVideo(Request $request): string
    {
        $file = $request->file('video_file');
        $name = uniqid('major_').'.'.($file->extension() ?: 'mp4');
        $file->move(public_path('Videos/uploads'), $name);

        return 'Videos/uploads/'.$name;
    }
}
