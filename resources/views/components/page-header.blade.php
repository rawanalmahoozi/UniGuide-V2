{{-- Top of inner pages: breadcrumbs, big bold title (original UniGuide style), optional lead text. --}}
@props(['title', 'crumbs' => [], 'lead' => null, 'center' => false])
<div class="wrap pt-8 pb-2 md:pt-10">
    @if ($crumbs)
        <nav aria-label="{{ __('Breadcrumb') }}" class="mb-5 text-sm text-muted {{ $center ? 'text-center' : '' }}">
            <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 {{ $center ? 'justify-center' : '' }}">
                <li><a href="{{ route('home') }}" class="hover:text-ink hover:underline">{{ __('Home') }}</a></li>
                @foreach ($crumbs as $label => $url)
                    <li aria-hidden="true" class="text-gray-300">/</li>
                    <li>
                        @if ($url)
                            <a href="{{ $url }}" class="hover:text-ink hover:underline">{{ $label }}</a>
                        @else
                            <span class="text-body" aria-current="page">{{ $label }}</span>
                        @endif
                    </li>
                @endforeach
            </ol>
        </nav>
    @endif
    <div class="flex flex-col gap-4 {{ $center ? 'items-center text-center' : 'md:flex-row md:items-end md:justify-between' }}">
        <div class="min-w-0">
            <h1 class="text-3xl font-bold tracking-tight text-ink md:text-4xl">{{ $title }}</h1>
            @if ($lead)<p class="mt-2 max-w-3xl text-base text-muted {{ $center ? 'mx-auto' : '' }}">{{ $lead }}</p>@endif
        </div>
        {{ $slot }}
    </div>
</div>
