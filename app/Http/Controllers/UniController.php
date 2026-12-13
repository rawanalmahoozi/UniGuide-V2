<?php

namespace App\Http\Controllers;

use App\Models\Major;
use App\Models\Scholarship;
use App\Models\University;

class UniController extends Controller
{
    /**
     * Homepage + university directory.
     * Previously the list of universities was hardcoded in this method, so
     * anything added to the database never appeared. It now reads from the database.
     */
    public function index()
    {
        $universities = University::withCount('majors')->orderBy('name')->get();

        return view('home', [
            'publicUniversities' => $universities->where('type', 'public'),
            'privateUniversities' => $universities->where('type', 'private'),
            'stats' => [
                'universities' => $universities->count(),
                'majors' => Major::count(),
                'scholarships' => Scholarship::where('is_active', true)->count(),
            ],
        ]);
    }

    /**
     * University profile. URLs now use a slug (/university/university-of-bahrain).
     * Old links that used the full name still work and are redirected.
     */
    public function show(string $slug)
    {
        $university = University::where('slug', $slug)->first();

        if (! $university) {
            $byName = University::where('name', $slug)->firstOrFail();

            return redirect()->route('university.show', $byName->slug, 301);
        }

        $university->load(['colleges' => fn ($q) => $q->withCount('majors')->orderBy('name')]);

        return view('university', compact('university'));
    }
}
