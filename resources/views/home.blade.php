<x-layout>
    {{-- Hero (centered, like the original homepage) --}}
    <section class="wrap pt-14 pb-10 text-center md:pt-20">
        <h1 class="text-4xl font-bold tracking-tight text-ink md:text-6xl">{{ __('Welcome to UniGuide') }}</h1>
        <p class="mt-4 text-lg text-muted md:text-xl">{{ __('Find Your Perfect Academic Path') }}</p>

        <form action="#directory" onsubmit="event.preventDefault(); filterUniversities(); document.getElementById('directory').scrollIntoView({behavior:'smooth'})"
              class="mx-auto mt-8 flex max-w-3xl gap-2 rounded-xl bg-white p-1.5 shadow-sm ring-1 ring-black/5" role="search">
            <label for="uniSearch" class="sr-only">{{ __('Search universities') }}</label>
            <input id="uniSearch" type="search" oninput="filterUniversities()" placeholder="{{ __('Search for a university…') }}"
                   class="min-w-0 flex-1 rounded-lg px-4 py-2.5 text-center text-sm focus:outline-none">
            <button class="btn btn-primary">{{ __('Search') }}</button>
        </form>

        <dl class="mx-auto mt-8 flex max-w-xl justify-center divide-x divide-gray-300 text-center rtl:divide-x-reverse">
            @foreach ([[$stats['universities'], __('Universities')], [$stats['majors'], __('Programs')], [$stats['scholarships'], __('Scholarships')]] as [$n, $label])
                <div class="px-6 sm:px-10">
                    <dd class="text-2xl font-bold text-ink tabular-nums">{{ $n }}</dd>
                    <dt class="text-xs text-muted">{{ $label }}</dt>
                </div>
            @endforeach
        </dl>
    </section>

    {{-- Services --}}
    <section class="wrap pb-6">
        @php($services = [
            [route('home').'#directory', __('University directory'), __('Profiles, colleges, programs, fees and admission requirements.'), 'M3 21h18M5 21V9l7-5 7 5v12M9 21v-6h6v6'],
            [route('scholarships'), __('Scholarship finder'), __('Enter your high-school average to see the scholarships you may qualify for.'), 'M12 14l9-5-9-5-9 5 9 5zm0 0v6m-6-3.5V11'],
            [route('ai.questionnaire'), __('Find your major'), __('A 21-question assessment that suggests majors matching your strengths.'), 'M9 5h6M9 3h6v4H9zM5 7h14v14H5zM9 12l2 2 4-4'],
            ['javascript:toggleChat()', __('Ask the assistant'), __('Ask questions in plain language and get answers from UniGuide’s data.'), 'M8 10h8M8 14h5m-9 6l2.5-3H18a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v14z'],
        ])
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($services as $i => [$href, $title, $text, $icon])
                <a href="{{ $href }}" class="panel group flex flex-col p-5 transition hover:-translate-y-0.5 hover:shadow-md">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg {{ $i === 3 ? 'bg-accent text-white' : 'bg-ink text-white' }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/></svg>
                    </span>
                    <span class="mt-4 font-semibold text-ink">{{ $title }}</span>
                    <span class="mt-1.5 flex-1 text-sm leading-6 text-muted">{{ $text }}</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Directory --}}
    <section id="directory" class="wrap scroll-mt-20 py-10">
        <div class="flex justify-center">
            <div class="inline-flex rounded-lg bg-white p-1 text-sm shadow-sm ring-1 ring-black/5" role="tablist">
                @foreach (['all' => __('All'), 'public' => __('Public'), 'private' => __('Private')] as $key => $label)
                    <button type="button" data-filter="{{ $key }}" onclick="setType('{{ $key }}')"
                            class="type-btn rounded-md px-5 py-1.5 font-medium {{ $key === 'all' ? 'bg-ink text-white' : 'text-muted hover:text-ink' }}">{{ $label }}</button>
                @endforeach
            </div>
        </div>

        @foreach (['public' => [__('Public Universities'), $publicUniversities], 'private' => [__('Private Universities'), $privateUniversities]] as $type => [$heading, $list])
            <div class="uni-group mt-10" data-type="{{ $type }}">
                <h2 class="section-divider mb-6">{{ $heading }}</h2>
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($list as $uni)
                        <a href="{{ route('university.show', $uni->slug) }}" class="uni-card panel group overflow-hidden transition hover:-translate-y-0.5 hover:shadow-md"
                           data-name="{{ strtolower($uni->name.' '.$uni->name_ar) }}">
                            <div class="aspect-[16/9] overflow-hidden bg-white">
                                <img src="{{ $uni->imageUrl() }}" alt="" loading="lazy" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]">
                            </div>
                            <div class="p-4">
                                <p class="font-semibold leading-snug text-ink">{{ $uni->t('name') }}</p>
                                <div class="mt-1 flex items-center justify-between text-xs text-muted">
                                    <span>{{ $type === 'public' ? __('Public University') : __('Private University') }}</span>
                                    <span>{{ trans_choice(':count program|:count programs', $uni->majors_count) }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach

        <p id="noResults" class="panel mt-10 hidden p-8 text-center text-muted">{{ __('No university matches your search.') }}</p>
    </section>

    <script>
    let currentType = 'all';
    function setType(type) {
        currentType = type;
        document.querySelectorAll('.type-btn').forEach(b => {
            const on = b.dataset.filter === type;
            b.classList.toggle('bg-ink', on); b.classList.toggle('text-white', on);
            b.classList.toggle('text-muted', !on);
        });
        filterUniversities();
    }
    // Client-side filtering only (no database query), so it is safe from injection.
    function filterUniversities() {
        const q = document.getElementById('uniSearch').value.toLowerCase().trim();
        let visible = 0;
        document.querySelectorAll('.uni-group').forEach(group => {
            let groupVisible = 0;
            group.querySelectorAll('.uni-card').forEach(card => {
                const show = (q === '' || card.dataset.name.includes(q));
                card.style.display = show ? '' : 'none';
                if (show) groupVisible++;
            });
            const typeOk = currentType === 'all' || group.dataset.type === currentType;
            group.style.display = (typeOk && groupVisible) ? '' : 'none';
            if (typeOk) visible += groupVisible;
        });
        document.getElementById('noResults').classList.toggle('hidden', visible > 0);
    }
    </script>
</x-layout>
