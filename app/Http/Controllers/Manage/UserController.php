<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\University;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/** Admins create accounts for reviewers and university representatives. */
class UserController extends Controller
{
    public function index()
    {
        return view('manage.users.index', ['users' => User::with('university')->orderBy('role')->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('manage.users.form', ['user' => new User(['role' => 'university', 'is_active' => true]), 'universities' => University::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, null);
        $user = User::create($data);
        ActivityLog::record('created', "Created account for {$user->email}", $user);

        return redirect()->route('manage.users.index')->with('success', __('Account created.'));
    }

    public function edit(User $user)
    {
        return view('manage.users.form', ['user' => $user, 'universities' => University::orderBy('name')->get()]);
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validated($request, $user);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        // Admins cannot lock themselves out.
        if ($user->is(auth()->user())) {
            $data['is_active'] = true;
            $data['role'] = 'admin';
        }
        $user->update($data);
        ActivityLog::record('updated', "Updated account {$user->email}", $user);

        return redirect()->route('manage.users.index')->with('success', __('Account updated.'));
    }

    private function validated(Request $request, ?User $user): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user?->id)],
            'role' => 'required|in:admin,university',
            'university_id' => 'nullable|required_if:role,university|exists:universities,id',
            'password' => [$user ? 'nullable' : 'required', Password::min(10)->letters()->numbers()],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        if ($data['role'] === 'admin') {
            $data['university_id'] = null;
        }

        return $data;
    }
}
