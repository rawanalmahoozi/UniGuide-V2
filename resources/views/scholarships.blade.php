<x-layout :title="__('Scholarships')">
    <x-page-header :title="__('Scholarship finder')" :crumbs="[__('Scholarships') => null]"
        :lead="__('Enter your high-school cumulative average (out of 100) to see the scholarships whose minimum requirement you meet.')"/>

    <div class="wrap py-10">
        <form method="GET" action="{{ route('scholarships') }}" class="panel flex flex-col gap-4 p-5 sm:flex-row sm:items-end">
            <div class="sm:w-64">
                <label for="gpa" class="label">{{ __('Your average (%)') }}</label>
                <input type="number" step="0.01" min="0" max="100" name="gpa" id="gpa" value="{{ $gpa }}" placeholder="{{ __('e.g. 92.5') }}" class="input">
                @error('gpa')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="flex gap-2">
                <button class="btn btn-primary">{{ __('Check eligibility') }}</button>
                @if ($gpa !== null && $gpa !== '')<a href="{{ route('scholarships') }}" class="btn btn-secondary">{{ __('Show all') }}</a>@endif
            </div>
        </form>

        <p class="mt-6 text-sm text-muted">
            @if ($gpa !== null && $gpa !== '')
                {{ trans_choice(':count scholarship matches an average of :gpa%.|:count scholarships match an average of :gpa%.', $scholarships->count(), ['gpa' => $gpa]) }}
            @else
                {{ trans_choice(':count scholarship listed.|:count scholarships listed.', $scholarships->count()) }}
            @endif
        </p>

        <div class="mt-4 grid gap-4 md:grid-cols-2">
            @forelse ($scholarships as $s)
                <article class="panel flex flex-col p-5">
                    <div class="flex items-start justify-between gap-4">
                        <h2 class="font-semibold leading-snug text-ink">{{ $s->t('name') }}</h2>
                        <span class="tag tag-ink shrink-0">{{ __('Min.') }} {{ rtrim(rtrim(number_format($s->min_gpa, 2), '0'), '.') }}%</span>
                    </div>
                    @if ($s->provider)<p class="mt-1 text-xs text-muted">{{ $s->provider }}</p>@endif
                    <p class="mt-3 flex-1 text-sm leading-6 text-muted">{{ \Illuminate\Support\Str::limit($s->t('description'), 160) }}</p>
                    <a href="{{ route('scholarships.show', $s) }}" class="mt-4 text-sm font-semibold text-ink hover:underline">{{ __('View details') }} <span class="dir-arrow">→</span></a>
                </article>
            @empty
                <div class="panel p-8 text-center text-sm text-muted md:col-span-2">
                    {{ __('No scholarships match this average yet. Check back later — new opportunities are added during the year.') }}
                </div>
            @endforelse
        </div>

        <p class="mt-8 text-xs leading-5 text-muted">{{ __('The minimum average is only one condition. Providers may also consider the major, nationality, income or an interview. Always read the provider’s official criteria.') }}</p>
    </div>
</x-layout>
