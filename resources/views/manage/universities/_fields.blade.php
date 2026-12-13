{{-- University profile fields. English first; Arabic folded into an optional section. --}}
@php($isAdmin = auth()->user()->isAdmin())
<div class="panel">
    <div class="panel-head"><h2 class="panel-title">{{ __('Basic information') }}</h2></div>
    <div class="panel-body grid gap-5 md:grid-cols-2">
        @if ($isAdmin)
            <x-field name="name" :label="__('University name')" :value="$university->name" required/>
            <div>
                <label for="f_type" class="label">{{ __('Type') }} <span class="text-bad">*</span></label>
                <select id="f_type" name="type" class="input">
                    <option value="public" @selected(old('type', $university->type) === 'public')>{{ __('Public') }}</option>
                    <option value="private" @selected(old('type', $university->type) === 'private')>{{ __('Private') }}</option>
                </select>
            </div>
        @else
            <div><p class="label">{{ __('University name') }}</p><p class="input bg-paper text-muted">{{ $university->name }}</p>
                <p class="hint">{{ __('Contact UniGuide to change the official name.') }}</p></div>
        @endif
        <x-field name="website" type="url" :label="__('Official website')" :value="$university->website" :hint="__('e.g. https://www.example.edu.bh')"/>
        @if ($isAdmin)
            <div>
                <label for="f_image" class="label">{{ __('Cover image') }}</label>
                <input id="f_image" type="file" name="image_file" accept="image/*" class="input">
                <p class="hint">{{ __('JPG or PNG, up to 2 MB. Leave empty to keep the current image.') }}</p>
                @error('image_file')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        @endif
    </div>
</div>

<div class="panel">
    <div class="panel-head"><h2 class="panel-title">{{ __('About the university') }}</h2></div>
    <div class="panel-body grid gap-5">
        <x-field name="overview" :label="__('Overview')" :value="$university->overview" rows="5"/>
        <x-field name="requirements" :label="__('Admission requirements')" :value="$university->requirements" rows="4"/>
        <x-field name="University_fees" :label="__('Tuition fees')" :value="$university->University_fees" rows="3"/>
        <x-field name="available_scholarships" :label="__('University scholarships and discounts')" :value="$university->available_scholarships" rows="3"/>
    </div>
</div>

<x-arabic-section :fields="['name_ar', 'overview_ar', 'requirements_ar', 'fees_ar', 'scholarships_ar']">
    <x-field name="name_ar" :label="__('University name')" :value="$university->name_ar"/>
    <div class="hidden md:block"></div>
    <x-field name="overview_ar" :label="__('Overview')" :value="$university->overview_ar" rows="5"/>
    <x-field name="requirements_ar" :label="__('Admission requirements')" :value="$university->requirements_ar" rows="5"/>
    <x-field name="fees_ar" :label="__('Tuition fees')" :value="$university->fees_ar" rows="3"/>
    <x-field name="scholarships_ar" :label="__('University scholarships and discounts')" :value="$university->scholarships_ar" rows="3"/>
</x-arabic-section>
