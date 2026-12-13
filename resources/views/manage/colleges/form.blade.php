@php($editing = $college->exists)
<x-manage-layout :title="$editing ? __('Edit college') : __('Add college')">
    <x-manage-title :title="$editing ? __('Edit college') : __('Add college')" :lead="$university->t('name')"/>
    <form method="POST" action="{{ $editing ? route('manage.colleges.update', $college) : route('manage.colleges.store', $university) }}" class="panel">
        @csrf @if ($editing) @method('PUT') @endif
        <div class="panel-body grid gap-5 md:grid-cols-2">
            <x-field name="name" :label="__('College name')" :value="$college->name" required/>
            <x-field name="name_ar" :label="__('College name in Arabic (optional)')" :value="$college->name_ar" dir="rtl"/>
        </div>
        <div class="flex flex-wrap items-center gap-2 border-t border-line px-5 py-4">
            <button class="btn btn-primary">{{ auth()->user()->isAdmin() ? __('Save and publish') : __('Submit for review') }}</button>
            <a href="{{ route('manage.universities.edit', $university) }}#programs" class="btn btn-secondary">{{ __('Cancel') }}</a>
        </div>
    </form>
    @if ($editing)
        <form method="POST" action="{{ route('manage.colleges.destroy', $college) }}" class="mt-6" onsubmit="return confirm(@js(__('Remove this college and all of its programs?')))">
            @csrf @method('DELETE')
            <button class="btn btn-danger">{{ auth()->user()->isAdmin() ? __('Delete college') : __('Request removal') }}</button>
        </form>
    @endif
</x-manage-layout>
