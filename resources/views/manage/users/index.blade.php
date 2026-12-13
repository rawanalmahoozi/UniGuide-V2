<x-manage-layout :title="__('Users')">
    <x-manage-title :title="__('Users')" :lead="__('Reviewers manage everything. University representatives can only propose changes to their own university.')">
        <a href="{{ route('manage.users.create') }}" class="btn btn-primary">+ {{ __('Add user') }}</a>
    </x-manage-title>
    <div class="panel overflow-x-auto">
        <table class="table">
            <thead><tr><th>{{ __('Name') }}</th><th>{{ __('Role') }}</th><th>{{ __('University') }}</th><th>{{ __('Last sign-in') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead>
            <tbody>
            @foreach ($users as $u)
                <tr>
                    <td><span class="font-medium text-ink">{{ $u->name }}</span><br><span class="text-xs text-muted">{{ $u->email }}</span></td>
                    <td>{{ $u->isAdmin() ? __('UniGuide reviewer') : __('University representative') }}</td>
                    <td class="text-muted">{{ $u->university?->t('name') ?? '—' }}</td>
                    <td class="text-xs text-muted">{{ $u->last_login_at?->diffForHumans() ?? __('Never') }}</td>
                    <td>@if($u->is_active)<span class="tag tag-ok">{{ __('Active') }}</span>@else<span class="tag tag-neutral">{{ __('Deactivated') }}</span>@endif</td>
                    <td class="text-end"><a href="{{ route('manage.users.edit', $u) }}" class="btn btn-secondary btn-sm">{{ __('Edit') }}</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</x-manage-layout>
