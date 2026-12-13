@php($lang = app()->getLocale() === 'ar' ? 'ar' : 'en')
@php($values = config('questionnaire.values'))
<x-layout :title="__('Find your major')">
    <x-page-header center :title="__('Find Your Perfect Major')"
        :lead="__('Answer honestly, there are no right or wrong answers.')"/>

    <div class="wrap grid gap-8 py-10 lg:grid-cols-[1fr_280px]">
        <form method="POST" action="{{ route('ai.predict') }}" id="quiz" class="min-w-0 space-y-4">
            @csrf
            @if ($errors->any())
                <div class="panel border-bad/30 bg-bad-soft px-4 py-3 text-sm text-bad">{{ __('Please answer every question before submitting.') }}</div>
            @endif

            @foreach ($questions as $i => $q)
                <fieldset class="panel question" id="q{{ $i + 1 }}">
                    <legend class="sr-only">{{ $q[$lang] }}</legend>
                    <div class="flex gap-4 border-b border-line px-5 py-4">
                        <span class="text-sm font-bold text-ink tabular-nums">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <p class="font-medium leading-6 text-ink">{{ $q[$lang] }}</p>
                    </div>
                    <div class="grid gap-1 p-3">
                        @foreach ($q['options'] as $j => $opt)
                            <label class="flex cursor-pointer items-center gap-3 rounded-lg px-3 py-2.5 text-sm hover:bg-paper has-[:checked]:bg-paper has-[:checked]:font-medium has-[:checked]:text-ink">
                                <input type="radio" name="{{ $q['trait'] }}" value="{{ $values[$j] }}" required
                                       @checked(old($q['trait']) == $values[$j]) class="h-4 w-4 accent-[#111111]">
                                <span>{{ $opt[$lang] }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach

            <div class="panel flex flex-col items-center gap-3 p-6 text-center">
                <p class="text-sm text-muted">{{ __('Your answers are used only to calculate your recommendation and improve UniGuide. No name or contact details are collected.') }}</p>
                <button class="btn btn-primary px-8 py-3 text-base">{{ __('See my recommended majors') }}</button>
            </div>
        </form>

        <aside class="hidden lg:block">
            <div class="panel sticky top-6 p-5">
                <p class="text-sm font-semibold text-ink">{{ __('Your progress') }}</p>
                <p class="mt-1 text-sm text-muted"><span id="answered">0</span> / {{ count($questions) }} {{ __('answered') }}</p>
                <div class="mt-3 h-2 overflow-hidden rounded-full bg-paper"><div id="bar" class="h-full w-0 bg-ink transition-all"></div></div>
                <p class="mt-4 text-xs leading-5 text-muted">{{ __('The result is a suggestion to help you explore, not a final decision. Talk it over with your family and school counsellor.') }}</p>
            </div>
        </aside>
    </div>

    <script>
    (function () {
        const total = {{ count($questions) }};
        const update = () => {
            const n = document.querySelectorAll('#quiz input[type=radio]:checked').length;
            document.getElementById('answered').textContent = n;
            document.getElementById('bar').style.width = (n / total * 100) + '%';
        };
        document.getElementById('quiz').addEventListener('change', update);
        update();
    })();
    </script>
</x-layout>
