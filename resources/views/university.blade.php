<x-layout :title="$university->t('name')">
    <x-page-header :title="$university->t('name')" :crumbs="[__('Universities') => route('home').'#directory', $university->t('name') => null]">
        <div class="flex flex-wrap items-center gap-2">
            <span class="tag tag-ink">{{ $university->type === 'public' ? __('Public university') : __('Private university') }}</span>
            <x-verified :date="$university->verified_at"/>
        </div>
    </x-page-header>

    <div class="wrap grid gap-8 py-10 lg:grid-cols-[1fr_320px]">
        <div class="min-w-0 space-y-6">
            @php($sections = [
                [__('Overview'), $university->t('overview')],
                [__('Admission requirements'), $university->t('requirements')],
                [__('Tuition fees'), $university->t('University_fees')],
                [__('University scholarships and discounts'), $university->t('available_scholarships')],
            ])
            @foreach ($sections as [$heading, $text])
                <section class="panel">
                    <div class="panel-head"><h2 class="panel-title">{{ $heading }}</h2></div>
                    <div class="panel-body">
                        @if ($text)
                            <p class="prose-text">{{ trim($text) }}</p>
                        @else
                            <p class="text-sm text-muted">{{ __('This information has not been provided yet.') }}</p>
                        @endif
                    </div>
                </section>
            @endforeach

            <section>
                <h2 class="section-title">{{ __('Colleges and schools') }}</h2>
                @if ($university->colleges->isEmpty())
                    <p class="panel mt-4 p-6 text-sm text-muted">{{ __('No colleges have been added for this university yet.') }}</p>
                @else
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        @foreach ($university->colleges as $college)
                            <a href="{{ route('colleges.show', $college->id) }}" class="panel group flex items-center justify-between gap-3 px-4 py-4 transition-colors hover:border-ink">
                                <span>
                                    <span class="block font-medium text-ink">{{ $college->t('name') }}</span>
                                    <span class="text-xs text-muted">{{ trans_choice(':count program|:count programs', $college->majors_count) }}</span>
                                </span>
                                <span class="dir-arrow text-muted group-hover:text-ink">→</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <aside class="space-y-5">
            <div class="panel overflow-hidden">
                <img src="{{ $university->imageUrl() }}" alt="{{ $university->name }}" class="aspect-[16/10] w-full object-cover">
                <dl class="divide-y divide-line text-sm">
                    <div class="flex justify-between gap-4 px-4 py-3"><dt class="text-muted">{{ __('Type') }}</dt><dd class="font-medium">{{ $university->type === 'public' ? __('Public') : __('Private') }}</dd></div>
                    <div class="flex justify-between gap-4 px-4 py-3"><dt class="text-muted">{{ __('Colleges') }}</dt><dd class="font-medium tabular-nums">{{ $university->colleges->count() }}</dd></div>
                    <div class="flex justify-between gap-4 px-4 py-3"><dt class="text-muted">{{ __('Programs') }}</dt><dd class="font-medium tabular-nums">{{ $university->colleges->sum('majors_count') }}</dd></div>
                    <div class="flex justify-between gap-4 px-4 py-3"><dt class="text-muted">{{ __('Last updated') }}</dt><dd class="font-medium">{{ $university->updated_at?->translatedFormat('j M Y') }}</dd></div>
                </dl>
                @if ($university->website)
                    <div class="border-t border-line p-4">
                        <a href="{{ $university->website }}" target="_blank" rel="noopener" class="btn btn-primary w-full">{{ __('Official website') }} ↗</a>
                    </div>
                @endif
            </div>
            <div class="panel p-4 text-sm leading-6 text-muted">
                <p class="font-semibold text-ink">{{ __('Before you apply') }}</p>
                <p class="mt-1">{{ __('Fees and requirements can change each academic year. Confirm the details with the university’s admissions office.') }}</p>
            </div>
        </aside>
    </div>
</x-layout>
