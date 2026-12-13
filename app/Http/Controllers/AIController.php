<?php

namespace App\Http\Controllers;

use App\Models\student_responses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIController extends Controller
{
    /** The questionnaire page. Questions live in config/questionnaire.php. */
    public function show()
    {
        return view('questionnaire', ['questions' => config('questionnaire.questions')]);
    }

    public function predict(Request $request)
    {
        $traits = collect(config('questionnaire.questions'))->pluck('trait')->all();

        // Every trait is required and must be one of the answer values (0.1 - 1.0).
        $answers = $request->validate(
            collect($traits)->mapWithKeys(fn ($t) => [$t => 'required|numeric|between:0,1'])->all()
        );

        // Call the Python AI service. If it is down or slow, show a friendly
        // message instead of crashing (before, this caused an error page).
        try {
            $response = Http::timeout(config('services.uniguide_ai.timeout'))
                ->post(config('services.uniguide_ai.predict_url'), $answers);
            $result = $response->successful() ? $response->json() : null;
        } catch (\Throwable $e) {
            Log::warning('AI predict service unavailable: '.$e->getMessage());
            $result = null;
        }

        if (! $result || empty($result['final_recommendation'])) {
            return back()->withInput()->with('error',
                __('The recommendation service is temporarily unavailable. Your answers are kept — please try again in a moment.'));
        }

        $saved = student_responses::create($answers + ['recommended_major' => $result['final_recommendation']]);

        // Remember which response belongs to this visitor, so the feedback
        // form updates the right row. (Before, it updated whichever response
        // was submitted last — possibly another student's.)
        session(['quiz_response_id' => $saved->id]);

        return view('results', compact('result'));
    }

    public function feedback(Request $request)
    {
        $data = $request->validate([
            'chosen_majors' => 'array',
            'chosen_majors.*' => 'string|max:255',
            'disagreement_majors' => 'array',
            'disagreement_majors.*' => 'string|max:255',
        ]);

        $response = student_responses::find(session('quiz_response_id'));
        if (! $response) {
            return response()->json(['success' => false], 404);
        }

        $response->update([
            'chosen_major' => implode(', ', $data['chosen_majors'] ?? []),
            'disagreement_majors' => implode(', ', array_filter($data['disagreement_majors'] ?? [])),
        ]);

        return response()->json(['success' => true]);
    }
}
