<x-manage-layout :title="__('Add university')">
    <x-manage-title :title="__('Add university')"/>
    <form method="POST" action="{{ route('manage.universities.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @include('manage.universities._fields')
        <div class="flex gap-2"><button class="btn btn-primary">{{ __('Create university') }}</button>
            <a href="{{ route('manage.universities.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a></div>
    </form>
</x-manage-layout>
