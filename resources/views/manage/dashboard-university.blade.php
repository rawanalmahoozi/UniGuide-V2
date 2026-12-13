<x-manage-layout :title="__('Dashboard')">
    <x-manage-title :title="$university->t('name')" :lead="__('Keep your university’s information accurate. Every change is checked by a UniGuide reviewer before it is published.')">
        <a href="{{ route('manage.universities.edit', $university) }}" class="btn btn-primary">{{ __('Edit university information') }}</a>
        <a href="{{ route('university.show', $university->slug) }}" target="_blank" class="btn btn-secondary">{{ __('View public page') }} ↗</a>
    </x-manage-title>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="panel p-5"><p class="text-sm text-muted">{{ __('Colleges') }}</p><p class="mt-1 text-3xl font-bold text-ink tabular-nums">{{ $university->colleges_count }}</p></div>
        <div class="panel p-5"><p class="text-sm text-muted">{{ __('Programs') }}</p><p class="mt-1 text-3xl font-bold text-ink tabular-nums">{{ $university->majors_count }}</p></div>
        <div class="panel p-5"><p class="text-sm text-muted">{{ __('Completeness') }}</p><p class="mt-1 text-3xl font-bold text-ink tabular-nums">{{ $coverage->coverage }}%</p>
            <p class="text-xs text-muted">{{ __(':done of :total programs have a description', ['done' => $coverage->described_count, 'total' => $coverage->majors_count]) }}</p></div>
        <div class="panel p-5"><p class="text-sm text-muted">{{ __('Waiting for review') }}</p><p class="mt-1 text-3xl font-bold tabular-nums {{ $pendingCount ? 'text-warn' : 'text-ink' }}">{{ $pendingCount }}</p></div>
    </div>

    <section class="panel mt-8">
        <div class="panel-head"><h2 class="panel-title">{{ __('Recent submissions') }}</h2>
            <a href="{{ route('manage.reviews.index', ['status' => 'all']) }}" class="text-sm font-semibold text-ink hover:underline">{{ __('See all') }}</a></div>
        @include('manage.partials.requests-table', ['requests' => $requests, 'showUniversity' => false])
    </section>

    <section class="panel mt-8 p-5 text-sm leading-6 text-muted">
        <p class="font-semibold text-ink">{{ __('How publishing works') }}</p>
        <ol class="mt-2 list-decimal space-y-1 ps-5">
            <li>{{ __('You edit your profile, colleges or programs and submit.') }}</li>
            <li>{{ __('A UniGuide reviewer compares the change with the current information.') }}</li>
            <li>{{ __('Once approved, it appears on the public site and your page is marked as verified.') }}</li>
        </ol>
    </section>
</x-manage-layout>
