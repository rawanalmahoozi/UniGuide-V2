@php($editing = $scholarship->exists)
<x-manage-layout :title="$editing ? __('Edit scholarship') : __('Add scholarship')">
    <x-manage-title :title="$editing ? $scholarship->name : __('Add scholarship')"/>
    <form method="POST" action="{{ $editing ? route('manage.scholarships.update', $scholarship) : route('manage.scholarships.store') }}" class="panel">
        @csrf @if ($editing) @method('PUT') @endif
        <div class="panel-body grid gap-5 md:grid-cols-2">
            <x-field name="name" :label="__('Scholarship name')" :value="$scholarship->name" required/>
            <x-field name="provider" :label="__('Provider')" :value="$scholarship->provider"/>
            <x-field name="min_gpa" type="number" :label="__('Minimum high-school average (%)')" :value="$scholarship->min_gpa" required/>
            <x-field class="md:col-span-2" name="description" :label="__('Description')" :value="$scholarship->description" rows="5"/>
            <x-field class="md:col-span-2" name="website" type="url" :label="__('Official application page')" :value="$scholarship->website" :hint="__('Students will see an “Apply” button linking here. Use the provider’s official page only.')"/>
            <label class="flex items-center gap-2 text-sm md:col-span-2">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $scholarship->is_active)) class="accent-[#111111]"> {{ __('Show on the public site') }}
            </label>
        </div>
        <div class="px-5 pb-5">
            <x-arabic-section :fields="['name_ar', 'description_ar']">
                <x-field name="name_ar" :label="__('Scholarship name')" :value="$scholarship->name_ar"/>
                <div class="hidden md:block"></div>
                <x-field class="md:col-span-2" name="description_ar" :label="__('Description')" :value="$scholarship->description_ar" rows="5"/>
            </x-arabic-section>
        </div>
        <div class="flex gap-2 border-t border-line px-5 py-4">
            <button class="btn btn-primary">{{ __('Save') }}</button>
            <a href="{{ route('manage.scholarships.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
        </div>
    </form>
    @if ($editing)
        <form method="POST" action="{{ route('manage.scholarships.destroy', $scholarship) }}" class="mt-6" onsubmit="return confirm(@js(__('Delete this scholarship?')))">
            @csrf @method('DELETE')<button class="btn btn-danger">{{ __('Delete scholarship') }}</button>
        </form>
    @endif
</x-manage-layout>
