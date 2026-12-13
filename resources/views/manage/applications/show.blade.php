<x-manage-layout :title="__('Sign-up request')">
    <x-manage-title :title="$app->universityLabel()" :lead="__('Sign-up request sent on :date', ['date' => $app->created_at->translatedFormat('j M Y, H:i')])">
        <x-status-tag :status="$app->status"/>
    </x-manage-title>

    <div class="grid gap-5 lg:grid-cols-2">
        <section class="panel">
            <div class="panel-head"><h2 class="panel-title">{{ __('University') }}</h2></div>
            <dl class="divide-y divide-line text-sm">
                <div class="flex justify-between gap-4 px-5 py-3"><dt class="text-muted">{{ __('Name') }}</dt><dd class="font-medium">{{ $app->universityLabel() }}</dd></div>
                <div class="flex justify-between gap-4 px-5 py-3"><dt class="text-muted">{{ __('On UniGuide') }}</dt><dd>{{ $app->isNewUniversity() ? __('No, it will be created') : __('Yes, already listed') }}</dd></div>
                @if ($app->type)<div class="flex justify-between gap-4 px-5 py-3"><dt class="text-muted">{{ __('Type') }}</dt><dd>{{ $app->type === 'public' ? __('Public') : __('Private') }}</dd></div>@endif
                @if ($app->website)<div class="flex justify-between gap-4 px-5 py-3"><dt class="text-muted">{{ __('Website') }}</dt><dd><a href="{{ $app->website }}" target="_blank" rel="noopener" class="underline">{{ $app->website }}</a></dd></div>@endif
            </dl>
        </section>
        <section class="panel">
            <div class="panel-head"><h2 class="panel-title">{{ __('Contact person') }}</h2></div>
            <dl class="divide-y divide-line text-sm">
                <div class="flex justify-between gap-4 px-5 py-3"><dt class="text-muted">{{ __('Name') }}</dt><dd class="font-medium">{{ $app->contact_name }}</dd></div>
                @if ($app->job_title)<div class="flex justify-between gap-4 px-5 py-3"><dt class="text-muted">{{ __('Job title') }}</dt><dd>{{ $app->job_title }}</dd></div>@endif
                <div class="flex justify-between gap-4 px-5 py-3"><dt class="text-muted">{{ __('Email') }}</dt><dd>{{ $app->email }}</dd></div>
                @if ($app->phone)<div class="flex justify-between gap-4 px-5 py-3"><dt class="text-muted">{{ __('Phone') }}</dt><dd dir="ltr">{{ $app->phone }}</dd></div>@endif
            </dl>
        </section>
    </div>

    @if ($app->message)
        <section class="panel mt-5 p-5 text-sm"><p class="font-semibold text-ink">{{ __('Message') }}</p><p class="prose-text mt-2 text-sm">{{ $app->message }}</p></section>
    @endif

    <p class="mt-5 text-xs text-muted">{{ __('Tip: check that the email belongs to the university’s own domain before approving.') }}</p>

    @if ($app->status === 'pending')
        <div class="mt-5 grid gap-4 md:grid-cols-2">
            <form method="POST" action="{{ route('manage.applications.approve', $app) }}" class="panel p-5">
                @csrf
                <p class="text-sm text-muted">{{ $app->isNewUniversity() ? __('Approving creates the university and the account.') : __('Approving creates the account for this university.') }}</p>
                <button class="btn btn-ok mt-3">{{ __('Approve') }}</button>
            </form>
            <form method="POST" action="{{ route('manage.applications.reject', $app) }}" class="panel p-5">
                @csrf
                <label for="reject_note" class="label">{{ __('Reason for rejection') }} <span class="text-bad">*</span></label>
                <textarea id="reject_note" name="note" rows="2" class="input" required>{{ old('note') }}</textarea>
                @error('note')<p class="field-error">{{ $message }}</p>@enderror
                <button class="btn btn-danger mt-3">{{ __('Reject') }}</button>
            </form>
        </div>
    @else
        <div class="panel mt-5 p-5 text-sm">
            <p class="font-semibold text-ink">{{ $app->status === 'approved' ? __('Approved') : __('Rejected') }} {{ __('by') }} {{ $app->reviewer?->name ?? '—' }} · {{ $app->reviewed_at?->translatedFormat('j M Y, H:i') }}</p>
            @if ($app->review_note)<p class="mt-2 text-muted">“{{ $app->review_note }}”</p>@endif
        </div>
    @endif

    <a href="{{ route('manage.applications.index') }}" class="mt-8 inline-block text-sm text-muted hover:text-ink"><span class="dir-arrow">←</span> {{ __('Back to list') }}</a>
</x-manage-layout>
