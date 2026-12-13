<x-manage-layout :title="__('Insights')">
    <x-manage-title :title="__('Reports')" :lead="__('What students are doing on UniGuide, based on anonymous assessment results and chatbot questions.')"/>
    @include('manage.partials.report-tabs')

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="panel p-5"><p class="text-sm text-muted">{{ __('Assessments completed') }}</p><p class="mt-1 text-3xl font-bold text-ink tabular-nums">{{ $quiz['total'] }}</p></div>
        <div class="panel p-5"><p class="text-sm text-muted">{{ __('With feedback') }}</p><p class="mt-1 text-3xl font-bold text-ink tabular-nums">{{ $quiz['feedback'] }}</p></div>
        <div class="panel p-5"><p class="text-sm text-muted">{{ __('Disagreed with top match') }}</p>
            <p class="mt-1 text-3xl font-bold text-ink tabular-nums">{{ $quiz['disagreeRate'] === null ? '—' : $quiz['disagreeRate'].'%' }}</p>
            <p class="text-xs text-muted">{{ __('of students who gave feedback') }}</p></div>
        <div class="panel p-5"><p class="text-sm text-muted">{{ __('Chatbot questions') }}</p><p class="mt-1 text-3xl font-bold text-ink tabular-nums">{{ $chatTotal }}</p></div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="panel">
            <div class="panel-head"><h2 class="panel-title">{{ __('Most recommended majors') }}</h2></div>
            <div class="panel-body space-y-3">
                @php($max = max($topMajors->max() ?? 1, 1))
                @forelse ($topMajors as $major => $count)
                    <div>
                        <div class="flex justify-between text-sm"><span>{{ $major }}</span><span class="tabular-nums text-muted">{{ $count }}</span></div>
                        <div class="mt-1 h-2 overflow-hidden rounded-full bg-paper"><div class="h-full bg-ink" style="width: {{ $count / $max * 100 }}%"></div></div>
                    </div>
                @empty
                    <p class="text-sm text-muted">{{ __('No assessments yet.') }}</p>
                @endforelse
            </div>
        </section>

        <section class="panel">
            <div class="panel-head"><h2 class="panel-title">{{ __('Questions not answered from UniGuide data') }}</h2></div>
            <p class="border-b border-line px-5 py-3 text-xs text-muted">{{ __('These went to the general AI model or failed. They show what information students look for that UniGuide does not have yet.') }}</p>
            <ul class="divide-y divide-line text-sm">
                @forelse ($unanswered as $q)
                    <li class="flex justify-between gap-4 px-5 py-2.5"><span>{{ $q->message }}</span>
                        <span class="tag {{ $q->handled_by === 'failed' ? 'tag-bad' : 'tag-neutral' }}">{{ $q->handled_by === 'failed' ? __('Failed') : __('AI') }}</span></li>
                @empty
                    <li class="px-5 py-8 text-center text-muted">{{ __('No questions recorded yet.') }}</li>
                @endforelse
            </ul>
        </section>
    </div>

    @include('manage.partials.coverage', ['coverage' => $coverage])
</x-manage-layout>
