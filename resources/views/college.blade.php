<x-layout :title="$college->t('name')">
    <x-page-header :title="$college->t('name')" :lead="$college->university->t('name')"
        :crumbs="[__('Universities') => route('home').'#directory', $college->university->t('name') => route('university.show', $college->university->slug), $college->t('name') => null]"/>

    <div class="wrap py-10">
        <h2 class="section-title">{{ __('Programs') }}</h2>
        @if ($college->majors->isEmpty())
            <p class="panel mt-4 p-8 text-center text-sm text-muted">{{ __('No programs have been added for this college yet.') }}</p>
        @else
            <div class="mt-4 panel divide-y divide-line">
                @foreach ($college->majors as $major)
                    <a href="{{ route('majors.show', $major->id) }}" class="group flex items-center justify-between gap-4 px-5 py-4 hover:bg-paper">
                        <span>
                            <span class="block font-medium text-ink group-hover:underline">{{ $major->t('name') }}</span>
                            @if ($major->duration)<span class="text-xs text-muted">{{ $major->duration }}</span>@endif
                        </span>
                        @if ($major->isEmpty())
                            <span class="tag tag-neutral">{{ __('Details coming soon') }}</span>
                        @else
                            <span class="dir-arrow text-muted">→</span>
                        @endif
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</x-layout>
