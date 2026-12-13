<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Controller;
use App\Models\ChatbotLog;
use App\Models\student_responses;

/** Turns the data UniGuide already collects into something useful. */
class InsightsController extends Controller
{
    public function index()
    {
        $responses = student_responses::all();
        $withFeedback = $responses->filter(fn ($r) => $r->chosen_major || $r->disagreement_majors);

        // A student "disagreed" when they marked the recommended major as not a fit.
        $disagreed = $withFeedback->filter(fn ($r) => $r->disagreement_majors
            && in_array($r->recommended_major, array_map('trim', explode(',', $r->disagreement_majors))));

        $topMajors = $responses->countBy('recommended_major')->sortDesc()->take(8);

        $chat = ChatbotLog::query();
        $chatTotal = (clone $chat)->count();
        // Questions UniGuide's own database could not answer (went to the AI or failed).
        $unanswered = ChatbotLog::whereIn('handled_by', ['ai', 'failed'])->latest()->take(15)->get();
        $byHandler = ChatbotLog::selectRaw('handled_by, count(*) as total')->groupBy('handled_by')->pluck('total', 'handled_by');

        return view('manage.insights', [
            'quiz' => [
                'total' => $responses->count(),
                'feedback' => $withFeedback->count(),
                'disagreeRate' => $withFeedback->count() ? round($disagreed->count() / $withFeedback->count() * 100) : null,
            ],
            'topMajors' => $topMajors,
            'chatTotal' => $chatTotal,
            'byHandler' => $byHandler,
            'unanswered' => $unanswered,
            'coverage' => DashboardController::coverage(),
        ]);
    }
}
