<div class="mt-auto position-fixed bottom-0 start-0"
     style="width: 15rem; margin-left: 1.5rem; margin-right: 1.5rem; margin-bottom: 1rem; padding: 0.75rem; background-color: #f8f9fa; border-radius: 0.375rem; box-shadow: 0 .125rem .25rem rgba(0,0,0,.075);">
    <small class="text-muted">Welcome,</small>
    <div class="fw-bold">{{ $name }}</div>

    @php
        $roleColor = match(strtolower($role)) {
            'admin' => 'bg-danger',
            'lecturer' => 'bg-primary',
            'programmer' => 'bg-success',
            'student' => 'bg-warning text-dark',
            default => 'bg-secondary',
        };
    @endphp

    <div class="badge {{ $roleColor }} text-uppercase mt-1">
        {{ $role }}
    </div>
</div>
