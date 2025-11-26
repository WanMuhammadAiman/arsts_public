<div class="container-fluid mt-4">

    {{-- Load user form --}}
    <div class="mb-4">
        @livewire('user.user-form', ['model_id' => $id_user], key($id_user ?? 'new'))
    </div>

    {{-- USER LIST TABLE --}}
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center ">
            <h5 class="mb-0">👥 User List</h5>
            <div class="d-flex align-items-center gap-2">
                <label class="me-2 mb-0">Show:</label>
                <select wire:model="filter.noofitem" class="form-select form-select-sm" style="width: 80px;">
                    <option value="10">10</option>
                    <option value="20">20</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
        </div>

        <div class="card-body">
            <div wire:loading.delay>
                <p class="text-muted"><em>Loading data...</em></p>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created</th>
                            <th>Updated</th>
                            <th style="width: 120px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            @php
                                $roleColor = match (strtolower($user->role)) {
                                    'admin' => 'bg-danger',
                                    'lecturer' => 'bg-primary',
                                    'programmer' => 'bg-success',
                                    'student' => 'bg-warning text-dark',
                                    default => 'bg-secondary',
                                };
                            @endphp
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td><span class="badge {{ $roleColor }}">{{ ucfirst($user->role) }}</span></td>
                                <td>{{ $user->created_at->format('d M Y') }}</td>
                                <td>{{ $user->updated_at->format('d M Y') }}</td>
                                <td>
                                    <button wire:click="selectItem({{ $user->id }}, 'update')"
                                        class="btn btn-sm btn-outline-primary me-1">
                                        <i class="fas fa-pen"></i>
                                    </button>
                                    <button wire:click="selectItem({{ $user->id }}, 'delete')"
                                        class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-muted">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer text-end">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('livewire:init', () => {
                window.addEventListener('confirm-delete', () => {
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "Once deleted, the user cannot be recovered.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, delete it!',
                        cancelButtonText: 'Cancel',
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            @this.call('delete');
                        }
                    });
                });
            });
        </script>
    @endpush

</div>
