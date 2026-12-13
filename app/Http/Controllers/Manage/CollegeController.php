<?php

namespace App\Http\Controllers\Manage;

use App\Models\College;
use App\Models\University;
use Illuminate\Http\Request;

class CollegeController extends ManageController
{
    public function create(University $university)
    {
        $this->authorizeUniversity($university);

        return view('manage.colleges.form', ['university' => $university, 'college' => new College]);
    }

    public function store(Request $request, University $university)
    {
        $this->authorizeUniversity($university);
        $data = $this->validated($request) + ['university_id' => $university->id];
        $result = $this->changes->submit(auth()->user(), $university, 'College', null, 'create', $data);

        return $this->done($result, 'manage.universities.edit', $university);
    }

    public function edit(College $college)
    {
        $this->authorizeUniversity($college->university);

        return view('manage.colleges.form', ['university' => $college->university, 'college' => $college]);
    }

    public function update(Request $request, College $college)
    {
        $this->authorizeUniversity($college->university);
        $result = $this->changes->submit(auth()->user(), $college->university, 'College', $college, 'update', $this->validated($request));

        return $this->done($result, 'manage.universities.edit', $college->university);
    }

    public function destroy(College $college)
    {
        $university = $college->university;
        $this->authorizeUniversity($university);
        $result = $this->changes->submit(auth()->user(), $university, 'College', $college, 'delete');

        return $this->done($result, 'manage.universities.edit', $university);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'name_ar' => 'nullable|string|max:255',
        ]);
    }
}
