<?php

namespace App\Http\Controllers\Manage;

use App\Models\ChangeRequest;
use Illuminate\Http\Request;

/**
 * Review queue. Admins see every submission and can approve/reject.
 * University representatives see only their own university's submissions.
 */
class ReviewController extends ManageController
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $status = $request->query('status', 'pending');

        $requests = ChangeRequest::with('user', 'university', 'reviewer')
            ->when(! $user->isAdmin(), fn ($q) => $q->where('university_id', $user->university_id))
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('manage.reviews.index', compact('requests', 'status'));
    }

    public function show(ChangeRequest $changeRequest)
    {
        abort_unless(auth()->user()->canManage($changeRequest->university), 403);

        return view('manage.reviews.show', ['cr' => $changeRequest->load('user', 'university', 'reviewer')]);
    }

    public function approve(Request $request, ChangeRequest $changeRequest)
    {
        abort_unless($changeRequest->status === 'pending', 422);
        $ok = $this->changes->approve($changeRequest, auth()->user(), $request->input('note'));

        return redirect()->route('manage.reviews.index')->with($ok ? 'success' : 'info',
            $ok ? __('Approved and published.') : __('The record no longer exists, so the request was closed.'));
    }

    public function reject(Request $request, ChangeRequest $changeRequest)
    {
        abort_unless($changeRequest->status === 'pending', 422);
        $request->validate(['note' => 'required|string|max:1000']);
        $this->changes->reject($changeRequest, auth()->user(), $request->input('note'));

        return redirect()->route('manage.reviews.index')->with('success', __('Request rejected. The university can see your note.'));
    }
}
