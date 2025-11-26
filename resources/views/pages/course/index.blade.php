@php
    $title = 'My Courses';
    $links = [['My Courses']];
@endphp

<x-layouts.app :title="$title" :links="$links">
    @livewire('course.my-course')
</x-layouts.app>
