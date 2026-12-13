@php($isAdmin = auth()->user()->isAdmin())
@php($labels = [
    'name' => __('Name (English)'), 'name_ar' => __('Name (Arabic)'), 'website' => __('Official website'),
    'overview' => __('Overview'), 'overview_ar' => __('Overview (Arabic)'),
    'requirements' => __('Admission requirements'), 'requirements_ar' => __('Admission requirements (Arabic)'),
    'University_fees' => __('Tuition fees'), 'fees_ar' => __('Tuition fees (Arabic)'),
    'available_scholarships' => __('University scholarships and discounts'), 'scholarships_ar' => __('Scholarships (Arabic)'),
    'description' => __('Description (English)'), 'description_ar' => __('Description (Arabic)'), 'duration' => __('Duration'),
    'Study_Plan' => __('Study plan'), 'Teaching_Methods' => __('Teaching methods'), 'Assessment_Methods' => __('Assessment methods'),
    'Skills' => __('Skills students gain'), 'Career_Opportunities' => __('Career paths'), 'college_id' => __('College'),
    'university_id' => __('University'), 'image' => __('Cover image'), 'type' => __('Type'),
    'video_link' => __('Explanatory video'),
])
@php($show = function ($v) {
    if (is_array($v)) return collect($v)->map(fn ($x, $k) => is_int($k) ? '• '.$x : $k.': '.$x)->implode("\n");
    return (string) $v;
})
@php($fields = array_keys(($cr->payload ?? []) + ($cr->original ?? [])))
<x-manage-layout :title="__('Review')">
    <x-manage-title :title="__(ucfirst($cr->action)).' · '.$cr->label()"
        :lead="__('Submitted by :name (:uni) on :date', ['name' => $cr->user->name, 'uni' => $cr->university->t('name'), 'date' => $cr->created_at->translatedFormat('j M Y, H:i')])">
        <x-status-tag :status="$cr->status"/>
    </x-manage-title>

    @if ($cr->action === 'delete')
        <div class="panel border-bad/30 bg-bad-soft p-5 text-sm text-bad">{{ __('The university asks to remove this record from UniGuide.') }} <strong>{{ $cr->original['name'] ?? '' }}</strong></div>
    @else
        <div class="panel overflow-x-auto">
            <table class="table">
                <thead><tr><th class="w-48">{{ __('Field') }}</th>
                    @if ($cr->action === 'update')<th>{{ __('Current') }}</th>@endif
                    <th>{{ $cr->action === 'update' ? __('Proposed') : __('Value') }}</th></tr></thead>
                <tbody>
                @foreach ($fields as $f)
                    @continue(in_array($f, ['university_id']))
                    @php($new = $cr->payload[$f] ?? null)
                    @if ($f === 'college_id') @php($new = \App\Models\College::find($new)?->name ?? $new) @endif
                    <tr>
                        <td class="font-medium text-ink">{{ $labels[$f] ?? $f }}</td>
                        @if ($cr->action === 'update')
                            @php($old = $cr->original[$f] ?? null)
                            @if ($f === 'college_id') @php($old = \App\Models\College::find($old)?->name ?? $old) @endif
                            <td class="whitespace-pre-line bg-bad-soft/40 text-muted">{{ $show($old) ?: '—' }}</td>
                        @endif
                        <td class="whitespace-pre-line bg-ok-soft/40" @if(str_ends_with($f, '_ar')) dir="rtl" @endif>
                            @if ($f === 'video_link' && $new)
                                <video class="w-full max-w-sm rounded-lg bg-black" controls preload="metadata"><source src="{{ asset($new) }}"></video>
                            @elseif ($f === 'video_link')
                                {{ __('Remove the video') }}
                            @else
                                {{ $show($new) ?: '—' }}
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if ($cr->status !== 'pending')
        <div class="panel mt-6 p-5 text-sm">
            <p class="font-semibold text-ink">{{ $cr->status === 'approved' ? __('Approved') : __('Rejected') }} {{ __('by') }} {{ $cr->reviewer?->name ?? '—' }} · {{ $cr->reviewed_at?->translatedFormat('j M Y, H:i') }}</p>
            @if ($cr->review_note)<p class="mt-2 text-muted">“{{ $cr->review_note }}”</p>@endif
        </div>
    @elseif ($isAdmin)
        <div class="mt-6 grid gap-4 md:grid-cols-2">
            <form method="POST" action="{{ route('manage.reviews.approve', $cr) }}" class="panel p-5">
                @csrf
                <label for="approve_note" class="label">{{ __('Note (optional)') }}</label>
                <textarea id="approve_note" name="note" rows="2" class="input"></textarea>
                <button class="btn btn-ok mt-3">{{ __('Approve and publish') }}</button>
            </form>
            <form method="POST" action="{{ route('manage.reviews.reject', $cr) }}" class="panel p-5">
                @csrf
                <label for="reject_note" class="label">{{ __('Reason for rejection') }} <span class="text-bad">*</span></label>
                <textarea id="reject_note" name="note" rows="2" class="input" required placeholder="{{ __('Explain what needs to change so the university can resubmit.') }}">{{ old('note') }}</textarea>
                @error('note')<p class="field-error">{{ $message }}</p>@enderror
                <button class="btn btn-danger mt-3">{{ __('Reject') }}</button>
            </form>
        </div>
    @else
        <p class="mt-6 text-sm text-muted">{{ __('This change is waiting for a UniGuide reviewer.') }}</p>
    @endif

    <a href="{{ route('manage.reviews.index') }}" class="mt-8 inline-block text-sm text-muted hover:text-ink"><span class="dir-arrow">←</span> {{ __('Back to list') }}</a>
</x-manage-layout>
