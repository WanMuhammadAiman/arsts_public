@php
    $title = 'Application Versions';
    $links = [
        ['My Applications', route('application.index')],
        ['Versions']
    ];
@endphp

<x-layouts.app :title="$title" :links="$links" :showConfigurator="false">
    @livewire('application.application-version-list', ['application' => $application])
</x-layouts.app>
