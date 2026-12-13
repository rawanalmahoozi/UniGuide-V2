<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Major; 
use App\Models\University;
use App\Models\ChatbotLog;


class ChatBotController extends Controller
{
    
    public function askDB(Request $request){
        $request->validate([
            'message' => 'required|string|max:500',
        ]);

        $message = strtolower(trim($request->message));
        [$handler, $answer] = $this->route($message);

        // Keep an anonymous record of the question and which part of the bot
        // answered it. The admin insights page uses this to show questions the
        // database could not answer.
        ChatbotLog::create(['message' => mb_substr($request->message, 0, 500), 'handled_by' => $handler]);

        return response()->json(['answer' => $answer]);
    }

    /**
     * Decides which part of the bot answers the message.
     * Returns [handler name, answer text].
     */
    private function route(string $message): array
    {

        //ready structure of answers the chatbot will use 
        if ($this->isGreeting($message)) {
            return ['greeting', __("Hello! I'm the UniGuide assistant. I can help you with:\n- What majors a university offers\n- Where you can study a specific major\n- Comparing two majors\n- Explaining what a major is about")];
        }

        if ($this->isAcademicTest($message)) {
            return ['quiz', __('Great! Open the "Find Your Major" page from the menu. After 21 short questions it will recommend your top 3 majors.')];
        }
        
        $majorsComparison = $this->compareMajorWithAI($message); //if the user asked to compare between two majors.
        if ($majorsComparison) {
            return ['compare', $majorsComparison];
        }

        $majorExplanation = $this->explainMajorWithAI($message); // a major explaination 
        if ($majorExplanation) {
            return ['explain', $majorExplanation];
        }
        

        $universityMajors = $this->getUniversityMajors($message); // will list all majors in a university
        if ($universityMajors) {
            return ['university_majors', $universityMajors];
        }
        

        $majorsUniversity = $this->getMajorUniversities($message); //will check where can a major be found
        if ($majorsUniversity) {
            return ['major_universities', $majorsUniversity];
        }


        //If the user asked something other than the boundries specified redirect them to a logical AI we have inside our python (we have ollama)
        $AI_Logic = $this->askAI($message);

        return [$AI_Logic === null ? 'failed' : 'ai', $AI_Logic ?? __("I'm not sure about this one. Try asking about a university or a major.")];
    }

    //private functoins the chatBot will use (they are called in the above lines.) 
    private function isGreeting($message)
    {
        $possibleGreeting = ['hi', 'hello', 'hey', 'good morning', 'good evening', 'good afternoon'];
        $words = explode(' ', $message);
        
        foreach($possibleGreeting as $g){
            if (in_array($g, $words)) 
                return true;
            if (str_word_count($g) > 1 && str_contains($message, $g))
                return true;
        }
        return false; 
    }

    private function isAcademicTest($message)
    {
        $possibleKeyWords = [
        'find my major', 'decide my major', 'dont know what to study', 
        'major quiz', 'not sure what to study', 'recommend a major',
        'help deciding', 'help me decide', 'which major should',
        'what major should', 'not sure which major', 'I need help deciding', 'help me choose a major'
        ];
        foreach($possibleKeyWords as $k){
            if(str_contains($message, $k))
                return true;
        }
        return false;
    }

    private function getUniversityMajors($message)
    {
        if (!str_contains($message, 'major') && !str_contains($message, 'offer') 
            && !str_contains($message, 'study') && !str_contains($message, 'have')) {
            return null;
        }

        $universities = University::with('colleges.majors')->get();
        foreach ($universities as $uni) {
            $uniName = strtolower($uni->name);
            similar_text($uniName, $message, $percent);
            if (str_contains($message, $uniName) || $percent > 70) {
                $majors = collect();
                foreach ($uni->colleges as $college) {
                    foreach ($college->majors as $major) {
                        $majors->push($major->name);
                    }
                }
                if ($majors->isEmpty()) {
                    return "I don't have major information for {$uni->name} yet.";
                }
                return "{$uni->name} offers the following majors:\n• " . $majors->implode("\n• ");
            }
        }
        return null;
    }

    private function getMajorUniversities($message)
    {
        $majors = Major::all();
        $allResults = collect();
        $lines = collect(); //will be used to structure the respond 
        
        //so that chatbot maps diffrent names with same major
        $synonyms = [
            'doctor' => 'medicine',
            'nurse' => 'nursing',
            'lawyer' => 'law',
            'engineer' => 'engineering',
            'programmer' => 'computer science',
            'developer' => 'software',
            'accountant' => 'accounting',
            'architect' => 'architecture',
            'data analysts' => 'data analysis',
        ];
        
        // Replace synonyms in message
        $searchMessage = $message;
        foreach ($synonyms as $word => $replacement) {
            if (str_contains($searchMessage, $word)) {
                $searchMessage = str_replace($word, $replacement, $searchMessage);
            }
        }

        foreach ($majors as $major) {
            $majorName = strtolower($major->name);
            $onlyName = strtolower(str_replace(
                ['Bachelor of ', 'Science in ', 'Bachelor of Science in ', 'Doctor of '], '', $majorName
            ));

            if (str_contains($searchMessage, $onlyName)) {
                $allResults->push($major);
                continue;
            }

            $keywords = array_filter(explode(' ', $onlyName), fn($k) => strlen($k) > 3);
            foreach ($keywords as $keyword) {
                similar_text($keyword, $searchMessage, $percent);
                if (str_contains($searchMessage, $keyword) || $percent > 70) {
                    $allResults->push($major);
                    break;
                }
            }
        }

        if ($allResults->isEmpty()) return null;

        foreach ($allResults as $major) {
            $universities = University::whereHas('colleges.majors', function($query) use($major) {
                $query->where('id', $major->id);
            })->pluck('name');

            if ($universities->isEmpty()) continue;

            foreach ($universities as $university) {
                $lines->push("• {$university} ({$major->name})");
            }
        }

        if ($lines->isEmpty()) {
            return "I couldn't find universities offering that in my database yet.";
        }

        if ($allResults->count() === 1) {
            return "{$allResults->first()->name} is offered at:\n" . $lines->implode("\n");
        }

        return "This major is offered at:\n" . $lines->implode("\n");
    }


    


    private function explainMajorWithAI($message)
    {
        $triggers = ['what is', 'explain', 'tell me about', 'what does', 'describe'];
        $triggered = false;
        foreach ($triggers as $t) {
            if (str_contains($message, $t)) {
                $triggered = true;
                break;
            }
        }
        if (!$triggered) 
            return null;
        $majors = Major::all();
        $foundMajor = null;

        foreach ($majors as $major) {
            $onlyName = strtolower(str_replace(
                ['Bachelor of ', 'Science in ', 'Bachelor of Science in '], '', strtolower($major->name)
            ));

            if (str_contains($message, $onlyName)) {
                $foundMajor = $major;
                break;
            }

            $keywords = array_filter(explode(' ', $onlyName), fn($k) => strlen($k) > 3);
            foreach ($keywords as $keyword) {
                similar_text($keyword, $message, $percent);
                if (str_contains($message, $keyword) || $percent > 70) {
                    $foundMajor = $major;
                    break 2;
                }
            }
        }

        if (!$foundMajor) return null;

        // If the AI service is not available, answer from UniGuide's own database
        // (the major's description) instead of showing an error.
        $fallback = $foundMajor->description
            ? "{$foundMajor->name}:\n".\Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', $foundMajor->description)), 600)
            : "I found {$foundMajor->name} in UniGuide, but there is no description yet. Try asking 'where can I study {$foundMajor->name}?'";

        try {
            $AIresponse = Http::timeout(config('services.uniguide_ai.timeout'))->post(config('services.uniguide_ai.chatbot_url'), [
                'message' => "Explain the university major '{$foundMajor->name}' to a student in Bahrain. Keep it under 5 sentences. Cover what it is, what students learn, and career options.",
            ]);

            $answer = $AIresponse->json('answer');

            return $this->isUsableAnswer($answer) ? $answer : $fallback;
        } catch (\Exception $e) {
            return $fallback;
        }
    }

    private function compareMajorWithAI ($message){
        $trigger = ['difference', 'vs', 'versus', 'different', 'compare'];
        $isTriggered = false; 
         
        foreach ($trigger as $t){
             if (str_contains($message, $t)) {
                $isTriggered = true;
                break;
            }
        }
        if (!$isTriggered)
            return null; 

       try {
        $AIresponse = Http::timeout(config('services.uniguide_ai.timeout'))->post(config('services.uniguide_ai.chatbot_url'), [
            'message' => "A student in Bahrain asked: '{$message}'. 
            If this is asking to compare two university majors, compare them in under 6 sentences covering what each one is, the core difference, what students learn, and career options.
            If one or both majors are not available in Bahrain, mention that briefly. If the message is not about comparing university majors, politely say you can only help with university 
            and major related questions."
        ]);
        $data = $AIresponse->json();
        return $this->isUsableAnswer($data['answer'] ?? null) ? $data['answer'] : null;
        } catch (\Exception $e) {
            return null; 
        }

    }


    private function askAI($message)
    {
        try{
            $AIresponse = Http::timeout(config('services.uniguide_ai.timeout'))->post(config('services.uniguide_ai.chatbot_url'), [
                'message' => $message
            ]);
            $data = $AIresponse->json();
            return $this->isUsableAnswer($data['answer'] ?? null) ? $data['answer'] : null;
        }
        catch (\Exception $e){
            return null;
        }
    }

    /**
     * The Python service replies "Sorry, I'm having trouble thinking right now..."
     * when Ollama is not running. Treat that as "no answer" so we can fall back.
     */
    private function isUsableAnswer($answer): bool
    {
        return is_string($answer) && $answer !== '' && ! str_starts_with($answer, "Sorry, I'm having trouble");
    }
}
