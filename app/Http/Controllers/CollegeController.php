<?php

namespace App\Http\Controllers;

use App\Models\College;

class CollegeController extends Controller
{
    public function show($id)
    {
        $college = College::with(['majors' => fn ($q) => $q->orderBy('name'), 'university'])->findOrFail($id);

        // A college with a single major goes straight to that major.
        if ($college->majors->count() === 1) {
            return redirect()->route('majors.show', $college->majors->first()->id);
        }

        return view('college', compact('college'));
    }
}
