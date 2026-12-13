<?php

namespace App\Http\Controllers;

use App\Models\Major;

class MajorController extends Controller
{
    public function show($id)
    {
        $major = Major::with('college.university')->findOrFail($id);

        return view('major', compact('major'));
    }
}
