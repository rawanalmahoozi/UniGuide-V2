<x-manage-layout :title="__('Change log')">
    <x-manage-title :title="__('Reports')" :lead="__('Every action in the management area, newest first.')"/>
    @include('manage.partials.report-tabs')
    <div class="panel overflow-x-auto">
        <table class="table">
            <thead><tr><th class="w-44">{{ __('When') }}</th><th class="w-48">{{ __('Who') }}</th><th>{{ __('What') }}</th></tr></thead>
            <tbody>
            @forelse ($logs as $log)
                <tr>
                    <td class="whitespace-nowrap text-xs text-muted">{{ $log->created_at->translatedFormat('j M Y, H:i') }}</td>
                    <td>{{ $log->user?->name ?? __('System') }}</td>
                    <td>{{ $log->description }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="py-8 text-center text-muted">{{ __('No activity yet.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $logs->links() }}</div>
</x-manage-layout>
