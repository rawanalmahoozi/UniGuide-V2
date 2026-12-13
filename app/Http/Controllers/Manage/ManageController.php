<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Controller;
use App\Models\University;
use App\Services\ChangeRequestService;

/** Shared helpers for the management area. */
abstract class ManageController extends Controller
{
    public function __construct(protected ChangeRequestService $changes) {}

    /** Representatives may only open their own university. */
    protected function authorizeUniversity(University $university): void
    {
        abort_unless(auth()->user()->canManage($university), 403);
    }

    /** Redirect with a message that matches what happened to the edit. */
    protected function done(string $result, string $route, $params = [])
    {
        $message = match ($result) {
            'applied' => __('Changes published.'),
            'pending' => __('Submitted for review. The change will appear on the public site once a UniGuide reviewer approves it.'),
            default => __('No changes to save.'),
        };

        return redirect()->route($route, $params)->with($result === 'unchanged' ? 'info' : 'success', $message);
    }

    /** "one item per line" textarea -> array */
    protected function lines(?string $text): ?array
    {
        $items = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $text))));

        return $items ?: null;
    }

    /** "Year 1: text" per line -> ['Year 1' => 'text'] */
    protected function plan(?string $text): ?array
    {
        $plan = [];
        foreach ($this->lines($text) ?? [] as $line) {
            [$label, $value] = array_pad(explode(':', $line, 2), 2, '');
            if (trim($value) === '') {
                $plan[] = trim($label);
            } else {
                $plan[trim($label)] = trim($value);
            }
        }

        return $plan ?: null;
    }
}
