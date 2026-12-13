@php($editing = $major->exists)
@php($isAdmin = auth()->user()->isAdmin())
@php($planText = collect($major->Study_Plan ?? [])->map(fn ($v, $k) => is_int($k) ? $v : "$k: $v")->implode("\n"))
@php($list = fn ($items) => implode("\n", $items ?? []))
<x-manage-layout :title="$editing ? __('Edit program') : __('Add program')">
    <x-manage-title :title="$editing ? $major->name : __('Add program')" :lead="$university->t('name')"/>
    <form method="POST" enctype="multipart/form-data" action="{{ $editing ? route('manage.majors.update', $major) : route('manage.majors.store', $university) }}" class="space-y-5">
        @csrf @if ($editing) @method('PUT') @endif

        <div class="panel">
            <div class="panel-head"><h2 class="panel-title">{{ __('Basic information') }}</h2></div>
            <div class="panel-body grid gap-5 md:grid-cols-2">
                <x-field name="name" :label="__('Program name')" :value="$major->name" required/>
                <div>
                    <label for="f_college_id" class="label">{{ __('College') }} <span class="text-bad">*</span></label>
                    <select id="f_college_id" name="college_id" class="input" required>
                        @foreach ($university->colleges as $c)
                            <option value="{{ $c->id }}" @selected(old('college_id', $major->college_id) == $c->id)>{{ $c->t('name') }}</option>
                        @endforeach
                    </select>
                    @error('college_id')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <x-field name="duration" :label="__('Duration')" :value="$major->duration" :hint="__('e.g. 4 years')"/>
                <div class="hidden md:block"></div>
                <x-field class="md:col-span-2" name="description" :label="__('Description')" :value="$major->description" rows="5"/>
            </div>
        </div>

        {{-- Explanatory video --}}
        <div class="panel">
            <div class="panel-head"><h2 class="panel-title">{{ __('Explanatory video') }}</h2></div>
            <div class="panel-body grid gap-5 md:grid-cols-2">
                <div>
                    @if ($major->video_link)
                        <video class="w-full rounded-lg bg-black" controls preload="metadata"><source src="{{ asset($major->video_link) }}"></video>
                        <label class="mt-3 flex items-center gap-2 text-sm"><input type="checkbox" name="remove_video" value="1" class="accent-[#dc2626]"> {{ __('Remove this video') }}</label>
                    @else
                        <div class="flex aspect-video items-center justify-center rounded-lg border-2 border-dashed border-line text-sm text-muted">{{ __('No video yet') }}</div>
                    @endif
                </div>
                <div>
                    <label for="f_video" class="label">{{ $major->video_link ? __('Replace video') : __('Upload video') }}</label>
                    <input id="f_video" type="file" name="video_file" accept="video/mp4,video/webm,video/quicktime" class="input">
                    <p class="hint">{{ __('MP4 or WebM, up to 100 MB. A short video (1–3 minutes) explaining what students learn works best.') }}</p>
                    @error('video_file')<p class="field-error">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-head"><h2 class="panel-title">{{ __('Program details') }}</h2></div>
            <div class="panel-body grid gap-5 md:grid-cols-2">
                <x-field class="md:col-span-2" name="study_plan" :label="__('Study plan')" :value="$planText" rows="4" :hint="__('One stage per line, written as  Year 1: what students study')"/>
                <x-field name="skills" :label="__('Skills students gain')" :value="$list($major->Skills)" rows="4" :hint="__('One item per line')"/>
                <x-field name="careers" :label="__('Career paths')" :value="$list($major->Career_Opportunities)" rows="4" :hint="__('One item per line')"/>
                <x-field name="teaching_methods" :label="__('Teaching methods')" :value="$list($major->Teaching_Methods)" rows="4" :hint="__('One item per line')"/>
                <x-field name="assessment_methods" :label="__('Assessment methods')" :value="$list($major->Assessment_Methods)" rows="4" :hint="__('One item per line')"/>
            </div>
        </div>

        <x-arabic-section :fields="['name_ar', 'description_ar']">
            <x-field name="name_ar" :label="__('Program name')" :value="$major->name_ar"/>
            <div class="hidden md:block"></div>
            <x-field class="md:col-span-2" name="description_ar" :label="__('Description')" :value="$major->description_ar" rows="5"/>
        </x-arabic-section>

        <div class="flex flex-wrap items-center gap-3">
            <button class="btn btn-primary">{{ $isAdmin ? __('Save and publish') : __('Submit for review') }}</button>
            <a href="{{ route('manage.universities.edit', $university) }}#programs" class="btn btn-secondary">{{ __('Cancel') }}</a>
            @unless ($isAdmin)<span class="text-xs text-muted">{{ __('Changes appear on the site after a UniGuide admin approves them.') }}</span>@endunless
        </div>
    </form>

    @if ($editing)
        <form method="POST" action="{{ route('manage.majors.destroy', $major) }}" class="mt-8 border-t border-line pt-6" onsubmit="return confirm(@js(__('Remove this program?')))">
            @csrf @method('DELETE')
            <button class="btn btn-danger">{{ $isAdmin ? __('Delete program') : __('Request removal') }}</button>
        </form>
    @endif
</x-manage-layout>
