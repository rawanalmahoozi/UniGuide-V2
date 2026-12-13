<x-layout :title="$scholarship->t('name')">
    <x-page-header :title="$scholarship->t('name')" :lead="$scholarship->provider"
        :crumbs="[__('Scholarships') => route('scholarships'), $scholarship->t('name') => null]"/>

    <div class="wrap grid gap-8 py-10 lg:grid-cols-[1fr_300px]">
        <section class="panel">
            <div class="panel-head"><h2 class="panel-title">{{ __('About this scholarship') }}</h2></div>
            <div class="panel-body"><p class="prose-text">{{ $scholarship->t('description') ?: __('This information has not been provided yet.') }}</p></div>
        </section>
        <aside class="panel h-fit">
            <dl class="divide-y divide-line text-sm">
                <div class="px-5 py-4">
                    <dt class="text-muted">{{ __('Minimum high-school average') }}</dt>
                    <dd class="mt-1 text-2xl font-bold text-ink">{{ rtrim(rtrim(number_format($scholarship->min_gpa, 2), '0'), '.') }}%</dd>
                </div>
                @if ($scholarship->provider)
                    <div class="px-5 py-4"><dt class="text-muted">{{ __('Provider') }}</dt><dd class="mt-1 font-medium">{{ $scholarship->provider }}</dd></div>
                @endif
            </dl>
            <div class="border-t border-line p-5">
                @if ($scholarship->website)
                    <a href="{{ $scholarship->website }}" target="_blank" rel="noopener" class="btn btn-primary w-full">{{ __('Apply on the official website') }} ↗</a>
                @else
                    <p class="text-xs leading-5 text-muted">{{ __('Applications are made directly with the provider. Contact them for dates and documents.') }}</p>
                @endif
            </div>
        </aside>
    </div>
</x-layout>
