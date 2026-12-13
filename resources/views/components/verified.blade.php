{{-- "Verified" stamp shown on university pages. --}}
@props(['date'])
@if ($date)
    <span {{ $attributes->merge(['class' => 'tag tag-ok']) }} title="{{ __('Reviewed by UniGuide') }}">
        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-8 8a1 1 0 01-1.4 0l-4-4a1 1 0 111.4-1.4L8 12.6l7.3-7.3a1 1 0 011.4 0z" clip-rule="evenodd"/></svg>
        {{ __('Verified') }} · {{ $date->translatedFormat('M Y') }}
    </span>
@else
    <span {{ $attributes->merge(['class' => 'tag tag-neutral']) }}>{{ __('Awaiting verification') }}</span>
@endif
