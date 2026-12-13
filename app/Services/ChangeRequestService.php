<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\ChangeRequest;
use App\Models\College;
use App\Models\Major;
use App\Models\University;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * The heart of the review workflow.
 *
 * Every edit in the management area goes through submit():
 *  - an admin's edit is applied immediately (and logged);
 *  - a university representative's edit is saved as a pending ChangeRequest
 *    and only reaches the live site after an admin approves it.
 */
class ChangeRequestService
{
    /**
     * @param  string  $action  create | update | delete
     * @return string  'applied', 'pending' or 'unchanged'
     */
    public function submit(User $user, University $university, string $type, ?Model $subject, string $action, array $data = []): string
    {
        // For updates, keep only the fields that actually changed.
        $original = [];
        if ($action === 'update') {
            foreach ($data as $field => $value) {
                if ($this->normalise($subject->{$field}) !== $this->normalise($value)) {
                    $original[$field] = $subject->{$field};
                } else {
                    unset($data[$field]);
                }
            }
            if (empty($data)) {
                return 'unchanged';
            }
        }
        if ($action === 'delete') {
            $original = ['name' => $subject->name];
        }

        if ($user->isAdmin()) {
            $model = $this->apply($type, $subject, $action, $data);
            $university->forceFill(['verified_at' => now()])->save();
            ActivityLog::record($action.'d', $this->describe($action, $type, $model ?? $subject, $data), $model ?? $subject);

            return 'applied';
        }

        $request = ChangeRequest::create([
            'user_id' => $user->id,
            'university_id' => $university->id,
            'subject_type' => $type,
            'subject_id' => $subject?->id,
            'action' => $action,
            'payload' => $data,
            'original' => $original,
        ]);
        ActivityLog::record('submitted', 'Submitted for review: '.$this->describe($action, $type, $subject, $data), $request);

        return 'pending';
    }

    public function approve(ChangeRequest $request, User $reviewer, ?string $note = null): bool
    {
        $subject = $request->subject();

        // The record may have been deleted since the request was made.
        if ($request->action !== 'create' && ! $subject) {
            $this->reject($request, $reviewer, __('The record no longer exists.'));

            return false;
        }

        DB::transaction(function () use ($request, $reviewer, $note, $subject) {
            $model = $this->apply($request->subject_type, $subject, $request->action, $request->payload ?? []);
            if ($request->action === 'create') {
                $request->subject_id = $model->id;
            }
            $request->fill([
                'status' => 'approved',
                'reviewer_id' => $reviewer->id,
                'review_note' => $note,
                'reviewed_at' => now(),
            ])->save();
            $request->university->forceFill(['verified_at' => now()])->save();
            ActivityLog::record('approved', 'Approved: '.$request->label(), $request);
        });

        return true;
    }

    public function reject(ChangeRequest $request, User $reviewer, ?string $note): void
    {
        // A video uploaded with a rejected request is never used, so delete the file.
        $video = $request->payload['video_link'] ?? null;
        if ($video && str_starts_with($video, 'Videos/uploads/') && is_file(public_path($video))) {
            @unlink(public_path($video));
        }

        $request->fill([
            'status' => 'rejected',
            'reviewer_id' => $reviewer->id,
            'review_note' => $note,
            'reviewed_at' => now(),
        ])->save();
        ActivityLog::record('rejected', 'Rejected: '.$request->label(), $request);
    }

    /** Writes the change to the live tables. */
    private function apply(string $type, ?Model $subject, string $action, array $data): ?Model
    {
        $class = match ($type) {
            'University' => University::class,
            'College' => College::class,
            'Major' => Major::class,
        };

        if ($action === 'create') {
            return $class::create($data);
        }
        if ($action === 'update') {
            $subject->update($data);

            return $subject;
        }
        $subject->delete(); // colleges/majors cascade in the database

        return null;
    }

    private function describe(string $action, string $type, ?Model $model, array $data): string
    {
        $name = $data['name'] ?? $model?->name ?? '';

        return ucfirst($action).' '.strtolower($type).($name ? " \"{$name}\"" : '');
    }

    /** Makes "" / null and arrays comparable so unchanged fields are skipped. */
    private function normalise($value)
    {
        if (is_array($value)) {
            return json_encode($value, JSON_UNESCAPED_UNICODE);
        }

        return trim((string) $value);
    }
}
