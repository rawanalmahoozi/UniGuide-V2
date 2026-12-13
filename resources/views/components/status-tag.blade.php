@props(['status'])
@php($map = ['pending' => ['tag-warn', __('Pending review')], 'approved' => ['tag-ok', __('Approved')], 'rejected' => ['tag-bad', __('Rejected')]])
<span class="tag {{ $map[$status][0] ?? 'tag-neutral' }}">{{ $map[$status][1] ?? $status }}</span>
