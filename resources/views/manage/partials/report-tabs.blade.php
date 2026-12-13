<div class="mb-6 inline-flex rounded-lg bg-white p-1 text-sm shadow-sm ring-1 ring-black/5">
    <a href="{{ route('manage.insights') }}" class="rounded-md px-4 py-1.5 font-medium {{ request()->routeIs('manage.insights') ? 'bg-ink text-white' : 'text-muted hover:text-ink' }}">{{ __('Insights') }}</a>
    <a href="{{ route('manage.activity') }}" class="rounded-md px-4 py-1.5 font-medium {{ request()->routeIs('manage.activity') ? 'bg-ink text-white' : 'text-muted hover:text-ink' }}">{{ __('Change log') }}</a>
</div>
