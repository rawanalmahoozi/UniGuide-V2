@props(['title' => null, 'description' => null])
@php($rtl = app()->getLocale() === 'ar')
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' | ' : '' }}{{ __('UniGuide') }}</title>
    <meta name="description" content="{{ $description ?? __('Explore universities, majors and scholarships in Bahrain, all in one place.') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-paper text-body antialiased">
<a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:start-2 focus:top-2 focus:z-50 focus:bg-white focus:px-3 focus:py-2">{{ __('Skip to content') }}</a>

{{-- Header (same structure as the original UniGuide navbar) --}}
@php($nav = [
    ['home', __('Home'), ['home', 'university.*', 'colleges.*', 'majors.*']],
    ['scholarships', __('Scholarships'), ['scholarships', 'scholarships.*']],
    ['ai.questionnaire', __('Find your major'), ['ai.*']],
])
<header class="sticky top-0 z-30 border-b border-black/5 bg-white/95 shadow-sm backdrop-blur">
    <div class="wrap flex h-16 items-center justify-between gap-4">
        <div class="flex items-center gap-6">
            <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-ink">{{ __('UniGuide') }}</a>
            <nav class="hidden items-center gap-2 md:flex" aria-label="{{ __('Main') }}">
                @foreach ($nav as [$route, $label, $patterns])
                    @php($active = request()->routeIs(...$patterns))
                    <a href="{{ route($route) }}" @if($active) aria-current="page" @endif class="nav-pill {{ $active ? 'nav-pill-active' : '' }}">{{ $label }}</a>
                @endforeach
            </nav>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('locale', $rtl ? 'en' : 'ar') }}" lang="{{ $rtl ? 'en' : 'ar' }}" class="rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-paper">{{ $rtl ? 'English' : 'العربية' }}</a>
            @auth
                <a href="{{ route('manage.dashboard') }}" class="btn btn-primary btn-sm hidden sm:inline-flex">{{ __('Dashboard') }}</a>
            @else
                <a href="{{ route('login') }}" class="hidden rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-paper sm:inline-block">{{ __('Sign in') }}</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm hidden sm:inline-flex">{{ __('Sign up') }}</a>
            @endauth
            <button type="button" class="btn btn-secondary btn-sm md:hidden" onclick="document.getElementById('mobileNav').classList.toggle('hidden')" aria-controls="mobileNav" aria-label="{{ __('Menu') }}">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </div>
    <nav id="mobileNav" class="hidden border-t border-line bg-white md:hidden">
        @foreach ($nav as [$route, $label])
            <a href="{{ route($route) }}" class="block border-b border-line px-6 py-3 text-sm font-medium text-ink">{{ $label }}</a>
        @endforeach
        @guest
            <a href="{{ route('login') }}" class="block border-b border-line px-6 py-3 text-sm font-medium text-ink">{{ __('Sign in') }}</a>
            <a href="{{ route('register') }}" class="block px-6 py-3 text-sm font-medium text-ink">{{ __('Sign up') }}</a>
        @endguest
    </nav>
</header>

<main id="main" class="flex-1">
    @if (session('error'))
        <div class="wrap mt-6"><div class="panel border-bad/30 bg-bad-soft px-4 py-3 text-sm text-bad" role="alert">{{ session('error') }}</div></div>
    @endif
    {{ $slot }}
</main>

<footer class="mt-16 border-t border-black/5 bg-white">
    <div class="wrap grid gap-8 py-10 md:grid-cols-4">
        <div class="md:col-span-2">
            <p class="text-lg font-bold text-ink">{{ __('UniGuide') }}</p>
            <p class="mt-2 max-w-md text-sm leading-6 text-muted">
                {{ __('An independent guidance platform that brings university, major and scholarship information in Bahrain together in one place.') }}
            </p>
        </div>
        <div>
            <p class="text-sm font-semibold text-ink">{{ __('Explore') }}</p>
            <ul class="mt-3 space-y-2 text-sm text-muted">
                <li><a class="hover:text-ink" href="{{ route('home') }}#directory">{{ __('Universities') }}</a></li>
                <li><a class="hover:text-ink" href="{{ route('scholarships') }}">{{ __('Scholarships') }}</a></li>
                <li><a class="hover:text-ink" href="{{ route('ai.questionnaire') }}">{{ __('Find your major') }}</a></li>
            </ul>
        </div>
        <div>
            <p class="text-sm font-semibold text-ink">{{ __('For universities') }}</p>
            <ul class="mt-3 space-y-2 text-sm text-muted">
                <li><a class="hover:text-ink" href="{{ route('register') }}">{{ __('Register your university') }}</a></li>
                <li><a class="hover:text-ink" href="{{ route('login') }}">{{ __('Sign in') }}</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-line">
        <p class="wrap py-5 text-xs leading-5 text-muted">
            {{ __('Information is provided by universities and reviewed by UniGuide. Always confirm admission requirements, fees and deadlines with the university before applying.') }}
            · © {{ date('Y') }} {{ __('UniGuide') }}
        </p>
    </div>
</footer>

<x-chatbot/>
</body>
</html>
