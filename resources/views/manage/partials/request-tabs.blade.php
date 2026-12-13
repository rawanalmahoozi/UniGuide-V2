{{-- Admin "Requests" page has two kinds: content changes and university sign-ups. --}}
@php($changes = \App\Models\ChangeRequest::pending()->count())
@php($signups = \App\Models\UniversityApplication::pending()->count())
<div class="mb-6 inline-flex rounded-lg bg-white p-1 text-sm shadow-sm ring-1 ring-black/5">
    <a href="{{ route('manage.reviews.index') }}" class="flex items-center gap-2 rounded-md px-4 py-1.5 font-medium {{ request()->routeIs('manage.reviews.*') ? 'bg-ink text-white' : 'text-muted hover:text-ink' }}">
        {{ __('Content changes') }} @if($changes)<span class="rounded-full bg-bad px-1.5 text-xs text-white">{{ $changes }}</span>@endif
    </a>
    <a href="{{ route('manage.applications.index') }}" class="flex items-center gap-2 rounded-md px-4 py-1.5 font-medium {{ request()->routeIs('manage.applications.*') ? 'bg-ink text-white' : 'text-muted hover:text-ink' }}">
        {{ __('Sign-ups') }} @if($signups)<span class="rounded-full bg-bad px-1.5 text-xs text-white">{{ $signups }}</span>@endif
    </a>
</div>
