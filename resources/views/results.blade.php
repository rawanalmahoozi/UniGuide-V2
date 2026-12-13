<x-layout :title="__('Your results')">
    <x-page-header center :title="__('Your Results Are Ready')" :lead="__('Based on your answers, here are your top major recommendations.')"/>

    <div class="wrap max-w-3xl py-8">
        {{-- Best match (black card, as in the original) --}}
        <section class="rounded-2xl bg-ink px-6 py-10 text-center text-white shadow-lg">
            <p class="text-xs font-semibold tracking-widest text-white/60 uppercase">{{ __('Your best match') }}</p>
            <p class="mt-2 text-3xl font-bold md:text-4xl">{{ $result['final_recommendation'] }}</p>
            <span class="mt-4 inline-block rounded-full border border-white/40 px-3 py-1 text-xs">
                {{ ($result['method_used'] ?? '') === 'cosine' ? __('High Confidence Match') : __('Model recommendation') }}
            </span>
        </section>

        <h2 class="mt-10 mb-4 text-lg font-bold text-ink">{{ __('Your Top 3 Matches') }}</h2>
        <div class="space-y-3">
            @foreach ($result['top_3'] ?? [] as $i => $match)
                <div class="panel flex items-center gap-5 px-5 py-4">
                    <span class="text-lg font-bold text-muted tabular-nums">#{{ $i + 1 }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold text-ink">{{ $match['Major'] }}</p>
                        <p class="text-xs text-muted">{{ __('Compatibility score') }}</p>
                    </div>
                    <div class="w-28 text-end">
                        <p class="text-xl font-bold text-ink tabular-nums">{{ $match['Percentage'] }}%</p>
                        <div class="mt-1 h-1.5 overflow-hidden rounded-full bg-paper"><div class="h-full rounded-full bg-ink" style="width: {{ (float) $match['Percentage'] }}%"></div></div>
                    </div>
                </div>
            @endforeach
        </div>
        @if (! empty($result['decision_tree_suggestion']))
            <div class="panel mt-3 px-5 py-3 text-sm">
                <span class="text-muted">{{ __('AI also considered:') }}</span>
                <span class="font-medium text-ink">{{ $result['decision_tree_suggestion'] }}</span>
            </div>
        @endif

        {{-- Feedback --}}
        @php($options = collect($result['top_3'] ?? [])->pluck('Major')->push($result['decision_tree_suggestion'] ?? null)->filter()->unique())
        <section id="feedbackCard" class="panel mt-10 px-6 py-8 text-center">
            <h2 class="text-lg font-bold text-ink">{{ __('Does this recommendation feel right to you?') }}</h2>
            <form id="feedbackForm" class="mt-2">
                <p class="text-sm text-muted">{{ __('Select all majors that feel like a good fit for you.') }}</p>
                <div class="mt-4 flex flex-wrap justify-center gap-2">
                    @foreach ($options as $m)
                        <label class="flex cursor-pointer items-center gap-2 rounded-full border border-line px-4 py-2 text-sm has-[:checked]:border-ink has-[:checked]:font-semibold">
                            <input type="checkbox" name="chosen_majors[]" value="{{ $m }}" class="accent-[#111111]"> {{ $m }}
                        </label>
                    @endforeach
                    <label class="flex cursor-pointer items-center gap-2 rounded-full border border-line px-4 py-2 text-sm has-[:checked]:border-ink has-[:checked]:font-semibold">
                        <input type="checkbox" name="chosen_majors[]" value="none" class="accent-[#111111]"> {{ __('None of these') }}
                    </label>
                </div>

                <p class="section-divider mt-8 text-sm font-normal text-muted">{{ __('What doesn’t feel right? (optional)') }}</p>
                <div class="mt-4 flex flex-wrap justify-center gap-2">
                    @foreach ($options as $m)
                        <label class="flex cursor-pointer items-center gap-2 rounded-full border border-line px-4 py-2 text-sm has-[:checked]:border-bad has-[:checked]:bg-bad-soft has-[:checked]:text-bad">
                            <input type="checkbox" name="disagreement_majors[]" value="{{ $m }}" class="accent-[#dc2626]"> {{ $m }}
                        </label>
                    @endforeach
                </div>

                <button type="button" onclick="submitFeedback()" class="btn btn-primary mt-8 px-6">{{ __('Submit feedback') }}</button>
                <p id="feedbackError" class="mt-3 hidden text-sm text-bad">{{ __('Something went wrong. Please try again.') }}</p>
            </form>
        </section>
        <div id="thankYou" class="mt-10 hidden rounded-xl bg-emerald-300 px-6 py-8 text-center text-emerald-950 shadow-sm">
            <p class="text-lg font-bold">{{ __('Thank you for your feedback!') }} 🎉</p>
            <p class="mt-1 text-sm">{{ __('Your response helps improve our AI for future students.') }}</p>
        </div>

        <div class="mt-10 flex flex-wrap justify-center gap-3">
            <a href="{{ route('ai.questionnaire') }}" class="btn btn-secondary">{{ __('Retake the quiz') }}</a>
            <a href="{{ route('home') }}#directory" class="btn btn-primary">{{ __('Explore universities') }}</a>
        </div>
    </div>

    <script>
    function submitFeedback() {
        fetch('{{ route('ai.feedback') }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
            body: new FormData(document.getElementById('feedbackForm')),
        })
        .then(r => r.json())
        .then(d => {
            if (!d.success) throw new Error();
            document.getElementById('feedbackCard').classList.add('hidden');
            document.getElementById('thankYou').classList.remove('hidden');
        })
        .catch(() => document.getElementById('feedbackError').classList.remove('hidden'));
    }
    </script>
</x-layout>
