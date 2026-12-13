<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\University;
use App\Models\UniversityApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/**
 * "Sign up" for universities. Students don't need an account.
 * The form creates a pending application; an admin approves it in
 * Requests -> Sign-ups, which creates the account (and the university if new).
 */
class RegisterController extends Controller
{
    public function show()
    {
        return view('auth.register', ['universities' => University::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'listed' => 'required|in:yes,no',
            'university_id' => 'required_if:listed,yes|nullable|exists:universities,id',
            'university_name' => 'required_if:listed,no|nullable|string|max:255|unique:universities,name',
            'type' => 'required_if:listed,no|nullable|in:public,private',
            'website' => 'nullable|url|max:255',
            'contact_name' => 'required|string|max:255',
            'job_title' => 'nullable|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:30',
            'password' => ['required', 'confirmed', Password::min(10)->letters()->numbers()],
            'message' => 'nullable|string|max:2000',
        ], [
            'university_name.unique' => __('This university is already on UniGuide. Choose it from the list instead.'),
            'email.unique' => __('An account with this email already exists. Try signing in.'),
        ]);

        // One open request per email.
        if (UniversityApplication::pending()->where('email', $data['email'])->exists()) {
            return back()->withInput()->withErrors(['email' => __('A request with this email is already waiting for review.')]);
        }

        UniversityApplication::create([
            'university_id' => $data['listed'] === 'yes' ? $data['university_id'] : null,
            'university_name' => $data['listed'] === 'no' ? $data['university_name'] : null,
            'type' => $data['listed'] === 'no' ? $data['type'] : null,
            'website' => $data['website'] ?? null,
            'contact_name' => $data['contact_name'],
            'job_title' => $data['job_title'] ?? null,
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password']),
            'message' => $data['message'] ?? null,
        ]);

        return redirect()->route('register.done');
    }

    public function done()
    {
        return view('auth.register-done');
    }
}
