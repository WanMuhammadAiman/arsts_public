<div class="container px-4">
    <div class="card shadow-sm mb-4">
        <div class="card-body d-flex align-items-center gap-3 p-4 justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <i class="fas fa-bell text-primary fs-3"></i>
                <div>
                    <h1 class="fw-bold text-dark mb-1">Notifications</h1>
                    <p class="text-muted mb-0">Check the latest updates on your applications here.</p>
                </div>
            </div>
            <button wire:click="clearAllNotifications" class="btn btn-danger btn-sm">Clear All</button>
        </div>
    </div>

    <div class="d-flex flex-column gap-3">
        @forelse ($notifications as $notification)
            <div wire:click="markAsReadAndRedirect({{ $notification->id }})" class="border rounded p-4 shadow-sm bg-white transition-all hover-shadow-sm position-relative" style="cursor: pointer; transition: all 0.3s;">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div class="flex-grow-1">
                        <h5 class="mb-2 {{ $notification->is_read ? 'text-muted' : 'fw-bold' }}">
                            @if($notification->version && $notification->version->type === 'webgl')
                                <i class="fas fa-cube me-2 text-success"></i>
                            @elseif($notification->version && $notification->version->type === '360video')
                                <i class="fas fa-vr-cardboard me-2 text-warning"></i>
                            @else
                                <i class="fas fa-bell me-2 text-primary"></i>
                            @endif
                            {{ $notification->title }}
                        </h5>
                        <p class="text-muted mb-2 ms-5">
                            {{ $notification->message ?? 'No additional details.' }}
                        </p>
                    </div>
                    <div class="text-end d-flex flex-column align-items-end gap-2">
                        <button wire:click.stop="toggleReadStatus({{ $notification->id }})" class="btn btn-outline-secondary btn-sm">
                            {{ $notification->is_read ? 'Mark Unread' : 'Mark Read' }}
                        </button>
                        <small class="text-muted">
                            <i class="far fa-clock me-1"></i>{{ $notification->created_at->format('d M Y H:i') }}
                        </small>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-muted text-center py-4">No notifications found.</div>
        @endforelse
    </div>
</div>
