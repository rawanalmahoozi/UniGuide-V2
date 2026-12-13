@php($isAdmin = auth()->user()->isAdmin())
<x-manage-layout :title="$isAdmin ? __('Requests') : __('My requests')">
    <x-manage-title :title="$isAdmin ? __('Requests') : __('My requests')"
        :lead="$isAdmin ? __('Changes sent by universities. Approve to publish, or reject with a note.') : __('Changes you sent to UniGuide and their status.')"/>
    @if ($isAdmin) @include('manage.partials.request-tabs') @endif
    <div class="mb-4 flex gap-1 border-b border-line text-sm">
        @foreach (['pending' => __('Waiting'), 'approved' => __('Approved'), 'rejected' => __('Rejected'), 'all' => __('All')] as $key => $label)
            <a href="{{ route('manage.reviews.index', ['status' => $key]) }}" class="-mb-px border-b-2 px-4 py-2.5 {{ $status === $key ? 'border-ink font-semibold text-ink' : 'border-transparent text-muted hover:text-ink' }}">{{ $label }}</a>
        @endforeach
    </div>
    <div class="panel">@include('manage.partials.requests-table', ['requests' => $requests, 'showUniversity' => $isAdmin])</div>
    <div class="mt-4">{{ $requests->links() }}</div>
</x-manage-layout>
