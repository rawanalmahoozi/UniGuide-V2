@php($isAdmin = auth()->user()->isAdmin())
<x-manage-layout :title="$university->t('name')">
    <x-manage-title :title="$university->t('name')"
        :lead="$isAdmin ? __('As a reviewer, your changes are published immediately and logged.') : __('Your changes are sent to UniGuide for review before they appear on the public site.')">
        <a href="{{ route('university.show', $university->slug) }}" target="_blank" class="btn btn-secondary">{{ __('View public page') }} ↗</a>
    </x-manage-title>

    @if ($pending->isNotEmpty())
        <div class="panel mb-6 border-warn/30 bg-warn-soft px-5 py-4 text-sm text-warn">
            <p class="font-semibold">{{ trans_choice(':count change is waiting for review.|:count changes are waiting for review.', $pending->count()) }}</p>
            <ul class="mt-2 space-y-1">
                @foreach ($pending as $cr)
                    <li><a href="{{ route('manage.reviews.show', $cr) }}" class="underline">{{ __(ucfirst($cr->action)) }} · {{ $cr->label() }}</a></li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-6 flex gap-1 border-b border-line text-sm" role="tablist">
        <a href="#profile" class="tab-link -mb-px border-b-2 border-ink px-4 py-2.5 font-semibold text-ink" onclick="showTab('profile')">{{ __('Profile') }}</a>
        <a href="#programs" class="tab-link -mb-px border-b-2 border-transparent px-4 py-2.5 text-muted hover:text-ink" onclick="showTab('programs')">{{ __('Colleges and programs') }}</a>
    </div>

    <form id="tab-profile" method="POST" action="{{ route('manage.universities.update', $university) }}" enctype="multipart/form-data" class="tab space-y-6">
        @csrf @method('PUT')
        @include('manage.universities._fields')
        <div class="sticky bottom-0 -mx-6 flex items-center gap-3 border-t border-line bg-white/95 px-6 py-4 backdrop-blur">
            <button class="btn btn-primary">{{ $isAdmin ? __('Save and publish') : __('Submit for review') }}</button>
            <span class="text-xs text-muted">{{ __('Only the fields you changed are submitted.') }}</span>
        </div>
    </form>

    <div id="tab-programs" class="tab hidden space-y-4">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('manage.colleges.create', $university) }}" class="btn btn-primary">+ {{ __('Add college') }}</a>
            @if ($university->colleges->isNotEmpty())
                <a href="{{ route('manage.majors.create', $university) }}" class="btn btn-secondary">+ {{ __('Add program') }}</a>
            @endif
        </div>
        @forelse ($university->colleges as $college)
            <section class="panel">
                <div class="panel-head">
                    <div><h2 class="panel-title">{{ $college->t('name') }}</h2>
                        <p class="text-xs text-muted">{{ trans_choice(':count program|:count programs', $college->majors->count()) }}</p></div>
                    <div class="flex gap-2">
                        <a href="{{ route('manage.majors.create', [$university, 'college' => $college->id]) }}" class="btn btn-secondary btn-sm">+ {{ __('Program') }}</a>
                        <a href="{{ route('manage.colleges.edit', $college) }}" class="btn btn-secondary btn-sm">{{ __('Edit') }}</a>
                    </div>
                </div>
                @foreach ($college->majors as $major)
                    <div class="flex items-center justify-between gap-4 border-b border-line px-5 py-3 text-sm last:border-0">
                        <span class="min-w-0">
                            <span class="font-medium text-ink">{{ $major->t('name') }}</span>
                            @if ($major->isEmpty())<span class="tag tag-warn ms-2">{{ __('No details yet') }}</span>
                            @elseif (! $major->description)<span class="tag tag-warn ms-2">{{ __('No description') }}</span>@endif
                        </span>
                        <a href="{{ route('manage.majors.edit', $major) }}" class="btn btn-secondary btn-sm">{{ __('Edit') }}</a>
                    </div>
                @endforeach
            </section>
        @empty
            <p class="panel p-8 text-center text-sm text-muted">{{ __('No colleges yet. Start by adding a college.') }}</p>
        @endforelse
    </div>

    <script>
    function showTab(name) {
        document.querySelectorAll('.tab').forEach(t => t.classList.toggle('hidden', t.id !== 'tab-' + name));
        document.querySelectorAll('.tab-link').forEach(l => {
            const on = l.getAttribute('href') === '#' + name;
            l.classList.toggle('border-ink', on); l.classList.toggle('border-transparent', !on);
            l.classList.toggle('text-ink', on); l.classList.toggle('font-semibold', on); l.classList.toggle('text-muted', !on);
        });
    }
    if (location.hash === '#programs') showTab('programs');
    </script>
</x-manage-layout>
