<x-manage-layout :title="__('Requests')">
    <x-manage-title :title="__('Requests')" :lead="__('Universities asking for an account on UniGuide.')"/>
    @include('manage.partials.request-tabs')

    <div class="mb-4 flex gap-1 border-b border-line text-sm">
        @foreach (['pending' => __('Waiting'), 'approved' => __('Approved'), 'rejected' => __('Rejected'), 'all' => __('All')] as $key => $label)
            <a href="{{ route('manage.applications.index', ['status' => $key]) }}" class="-mb-px border-b-2 px-4 py-2.5 {{ $status === $key ? 'border-ink font-semibold text-ink' : 'border-transparent text-muted hover:text-ink' }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="panel overflow-x-auto">
        @if ($applications->isEmpty())
            <p class="px-5 py-10 text-center text-sm text-muted">{{ __('No sign-up requests here.') }}</p>
        @else
            <table class="table">
                <thead><tr><th>{{ __('University') }}</th><th>{{ __('Contact') }}</th><th>{{ __('Sent') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead>
                <tbody>
                @foreach ($applications as $a)
                    <tr>
                        <td><span class="font-medium text-ink">{{ $a->universityLabel() }}</span>
                            @if ($a->isNewUniversity() && $a->status === 'pending')<span class="tag tag-warn ms-1">{{ __('New university') }}</span>@endif</td>
                        <td>{{ $a->contact_name }}<br><span class="text-xs text-muted">{{ $a->email }}</span></td>
                        <td class="text-xs text-muted">{{ $a->created_at->translatedFormat('j M Y') }}</td>
                        <td><x-status-tag :status="$a->status"/></td>
                        <td class="text-end"><a href="{{ route('manage.applications.show', $a) }}" class="btn btn-secondary btn-sm">{{ $a->status === 'pending' ? __('Review') : __('Details') }}</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
    <div class="mt-4">{{ $applications->links() }}</div>
</x-manage-layout>
