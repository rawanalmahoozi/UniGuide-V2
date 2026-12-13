@props(['title' => null])
@php($rtl = app()->getLocale() === 'ar')
@php($user = auth()->user())
@php($pendingChanges = \App\Models\ChangeRequest::pending()->when(! $user->isAdmin(), fn ($q) => $q->where('university_id', $user->university_id))->count())
@php($pendingTotal = $pendingChanges + ($user->isAdmin() ? \App\Models\UniversityApplication::pending()->count() : 0))
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">
    <title>{{ $title ? $title.' | ' : '' }}{{ __('UniGuide') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper text-body antialiased">
<div class="lg:flex">
    {{-- Sidebar --}}
    <aside class="border-b border-black/5 bg-white lg:sticky lg:top-0 lg:h-screen lg:w-60 lg:shrink-0 lg:border-e lg:border-b-0">
        <div class="px-5 py-5">
            <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-ink">{{ __('UniGuide') }}</a>
            <p class="text-xs text-muted">{{ $user->isAdmin() ? __('Admin') : $user->university?->t('name') }}</p>
        </div>
        @php($links = $user->isAdmin() ? [
            ['manage.dashboard', __('Dashboard'), 'manage.dashboard'],
            ['manage.reviews.index', __('Requests'), 'manage.reviews.*|manage.applications.*', $pendingTotal],
            ['manage.universities.index', __('Universities'), 'manage.universities.*|manage.colleges.*|manage.majors.*'],
            ['manage.scholarships.index', __('Scholarships'), 'manage.scholarships.*'],
            ['manage.users.index', __('Users'), 'manage.users.*'],
            ['manage.insights', __('Reports'), 'manage.insights|manage.activity'],
        ] : [
            ['manage.dashboard', __('Dashboard'), 'manage.dashboard'],
            ['manage.universities.index', __('My university'), 'manage.universities.*|manage.colleges.*|manage.majors.*'],
            ['manage.reviews.index', __('My requests'), 'manage.reviews.*', $pendingTotal],
        ])
        <nav class="flex gap-1 overflow-x-auto px-3 pb-3 lg:flex-col">
            @foreach ($links as $link)
                @php($active = collect(explode('|', $link[2]))->contains(fn ($p) => request()->routeIs($p)))
                <a href="{{ route($link[0]) }}" class="flex items-center justify-between gap-3 whitespace-nowrap rounded-lg px-3 py-2 text-sm {{ $active ? 'bg-ink font-semibold text-white' : 'text-gray-700 hover:bg-paper' }}">
                    {{ $link[1] }}
                    @if (! empty($link[3]))<span class="rounded-full bg-bad px-2 py-0.5 text-xs font-semibold text-white">{{ $link[3] }}</span>@endif
                </a>
            @endforeach
        </nav>
    </aside>

    <div class="min-w-0 flex-1">
        <header class="flex items-center justify-between gap-4 border-b border-black/5 bg-white px-6 py-3 text-sm">
            <a href="{{ route('home') }}" class="text-muted hover:text-ink"><span class="dir-arrow">←</span> {{ __('View public site') }}</a>
            <div class="flex items-center gap-3">
                <a href="{{ route('locale', $rtl ? 'en' : 'ar') }}" class="rounded-lg px-2 py-1 font-medium text-gray-700 hover:bg-paper">{{ $rtl ? 'English' : 'العربية' }}</a>
                <span class="hidden text-muted sm:inline">{{ $user->name }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-secondary btn-sm">{{ __('Sign out') }}</button></form>
            </div>
        </header>

        <main class="px-6 py-8">
            <div class="mx-auto max-w-6xl">
                @foreach (['success', 'info'] as $key)
                    @if (session($key))
                        <div class="panel mb-6 px-4 py-3 text-sm {{ $key === 'success' ? 'border-ok/30 bg-ok-soft text-ok' : 'text-ink' }}" role="status">{{ session($key) }}</div>
                    @endif
                @endforeach
                @if ($errors->any())
                    <div class="panel mb-6 border-bad/30 bg-bad-soft px-4 py-3 text-sm text-bad" role="alert">{{ __('Please correct the highlighted fields.') }}</div>
                @endif
                {{ $slot }}
            </div>
        </main>
    </div>
</div>
</body>
</html>
