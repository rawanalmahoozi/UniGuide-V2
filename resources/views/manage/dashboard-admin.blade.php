<x-manage-layout :title="__('Dashboard')">
    <x-manage-title :title="__('Welcome, :name', ['name' => auth()->user()->name])" :lead="__('Here is what needs your attention today.')"/>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            [__('Requests waiting'), $stats['pending'], route('manage.reviews.index'), $stats['pending'] ? 'text-bad' : 'text-ink'],
            [__('Universities'), $stats['universities'], route('manage.universities.index'), 'text-ink'],
            [__('Programs'), $stats['majors'], route('manage.universities.index'), 'text-ink'],
            [__('Scholarships'), $stats['scholarships'], route('manage.scholarships.index'), 'text-ink'],
        ] as [$label, $n, $href, $color])
            <a href="{{ $href }}" class="panel p-5 transition hover:shadow-md">
                <p class="text-sm text-muted">{{ $label }}</p>
                <p class="mt-1 text-3xl font-bold tabular-nums {{ $color }}">{{ $n }}</p>
            </a>
        @endforeach
    </div>

    <section class="panel mt-8">
        <div class="panel-head"><h2 class="panel-title">{{ __('Needs your attention') }}</h2></div>
        @forelse ($attention as $item)
            <a href="{{ $item['url'] }}" class="flex items-center justify-between gap-4 border-b border-line px-5 py-3.5 last:border-0 hover:bg-paper">
                <span class="min-w-0">
                    <span class="tag {{ $item['kind'] === 'signup' ? 'tag-warn' : 'tag-ink' }} me-2">{{ $item['kind'] === 'signup' ? __('Sign-up') : __('Change') }}</span>
                    <span class="text-sm font-medium text-ink">{{ $item['title'] }}</span>
                    <span class="block text-xs text-muted">{{ $item['meta'] }}</span>
                </span>
                <span class="btn btn-secondary btn-sm">{{ __('Review') }}</span>
            </a>
        @empty
            <p class="px-5 py-10 text-center text-sm text-muted">{{ __('All done — nothing is waiting for review.') }}</p>
        @endforelse
    </section>

    <section class="mt-8">
        <h2 class="mb-3 text-sm font-semibold text-muted">{{ __('Quick actions') }}</h2>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('manage.universities.create') }}" class="btn btn-secondary">+ {{ __('Add university') }}</a>
            <a href="{{ route('manage.scholarships.create') }}" class="btn btn-secondary">+ {{ __('Add scholarship') }}</a>
            <a href="{{ route('manage.users.create') }}" class="btn btn-secondary">+ {{ __('Add user') }}</a>
            <a href="{{ route('manage.insights') }}" class="btn btn-secondary">{{ __('See reports') }}</a>
        </div>
    </section>
</x-manage-layout>
