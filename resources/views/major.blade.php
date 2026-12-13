@php($uni = $major->college->university)
<x-layout :title="$major->t('name')">
    <x-page-header center :title="$major->t('name')" :lead="$major->college->t('name').' · '.$uni->t('name')"
        :crumbs="[$uni->t('name') => route('university.show', $uni->slug), $major->college->t('name') => route('colleges.show', $major->college_id), $major->t('name') => null]"/>

    <div class="wrap max-w-4xl space-y-5 py-8">
        @if ($major->isEmpty())
            <div class="panel p-10 text-center">
                <p class="text-lg font-semibold text-ink">{{ __('Details coming soon') }}</p>
                <p class="mx-auto mt-2 max-w-lg text-sm text-muted">{{ __('The university has not provided the details for this program yet. Check the university’s website in the meantime.') }}</p>
            </div>
        @else
            @if ($major->video_link)
                <video class="mx-auto block w-full max-w-2xl rounded-xl bg-black shadow-md" controls preload="metadata">
                    <source src="{{ asset($major->video_link) }}">
                </video>
            @endif

            @if ($major->t('description'))
                <section class="panel p-5">
                    <h2 class="panel-title">{{ __('Description') }}</h2>
                    <p class="prose-text mt-2 text-sm leading-6">{{ trim(preg_replace('/[ \t]+/', ' ', $major->t('description'))) }}</p>
                </section>
            @endif

            @if ($major->duration)
                <section class="panel p-5">
                    <h2 class="panel-title">{{ __('Duration') }}</h2>
                    <p class="mt-1 text-sm">{{ $major->duration }}</p>
                </section>
            @endif

            @if ($major->Study_Plan)
                <section class="panel p-5">
                    <h2 class="panel-title">{{ __('Study plan') }}</h2>
                    <div class="mt-4 grid gap-x-8 gap-y-5 sm:grid-cols-2">
                        @foreach ($major->sortedStudyPlan() as $year => $plan)
                            <div>
                                <p class="text-sm font-semibold text-blue-700">{{ is_int($year) ? __('Stage').' '.($year + 1) : $year }}</p>
                                <p class="mt-1 text-sm leading-6 text-muted">{{ $plan }}</p>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            @if ($major->Skills)
                <section class="panel p-5">
                    <h2 class="panel-title">{{ __('Skills you will gain:') }}</h2>
                    <ul class="mt-3 grid gap-x-8 gap-y-2 text-sm sm:grid-cols-2">
                        @foreach ($major->Skills as $skill)<li class="flex gap-2"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-ink"></span>{{ $skill }}</li>@endforeach
                    </ul>
                </section>
            @endif

            @if ($major->Teaching_Methods || $major->Assessment_Methods)
                <div class="grid gap-5 sm:grid-cols-2">
                    @foreach ([[__('Teaching methods'), $major->Teaching_Methods], [__('Assessment methods'), $major->Assessment_Methods]] as [$heading, $items])
                        @if ($items)
                            <section class="panel p-5">
                                <h2 class="panel-title">{{ $heading }}</h2>
                                <ul class="mt-3 space-y-2 text-sm">
                                    @foreach ($items as $item)<li class="flex gap-2"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-ink"></span>{{ $item }}</li>@endforeach
                                </ul>
                            </section>
                        @endif
                    @endforeach
                </div>
            @endif

            @if ($major->Career_Opportunities)
                <section class="panel p-5">
                    <h2 class="panel-title">{{ __('Career Opportunities in the Future') }}</h2>
                    <div class="mt-3 grid gap-2 sm:grid-cols-2">
                        @foreach ($major->Career_Opportunities as $career)<div class="rounded-lg bg-paper px-3 py-2 text-sm">{{ $career }}</div>@endforeach
                    </div>
                </section>
            @endif
        @endif

        <div class="flex flex-wrap justify-center gap-3 pt-4">
            <a href="{{ route('university.show', $uni->slug) }}" class="btn btn-secondary">{{ __('Back to university') }}</a>
            {{-- A college with one program opens that program directly, so "back to college" would loop. --}}
            @if ($major->college->majors()->count() > 1)
                <a href="{{ route('colleges.show', $major->college_id) }}" class="btn btn-secondary">{{ __('Back to college') }}</a>
            @endif
        </div>
    </div>
</x-layout>
