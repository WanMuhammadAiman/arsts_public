@php
    $title = 'User Management';
    $links = [['User Management']];
@endphp

<x-layouts.app :title="$title" :links="$links">
    @livewire('user.user-list')
</x-layouts.app>
