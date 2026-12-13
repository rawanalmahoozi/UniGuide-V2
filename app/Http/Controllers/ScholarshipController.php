<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use Illuminate\Http\Request;

class ScholarshipController extends Controller
{
    public function index(Request $request)
    {
        // The "GPA" here is the high-school average in percent (0-100).
        $request->validate(['gpa' => 'nullable|numeric|min:0|max:100']);
        $gpa = $request->query('gpa');

        $scholarships = Scholarship::where('is_active', true)
            ->when($gpa !== null && $gpa !== '', fn ($q) => $q->where('min_gpa', '<=', $gpa))
            ->orderByDesc('min_gpa')
            ->get();

        return view('scholarships', compact('scholarships', 'gpa'));
    }

    public function show(Scholarship $scholarship)
    {
        abort_unless($scholarship->is_active, 404);

        return view('scholarships-show', compact('scholarship'));
    }
}
