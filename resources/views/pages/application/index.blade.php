@php
    $title = 'My Applications';
    $links = [['My Applications']];
@endphp

<x-layouts.app :title="$title" :links="$links">
    @livewire('application.my-application')
</x-layouts.app>
