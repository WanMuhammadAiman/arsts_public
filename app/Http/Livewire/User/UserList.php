<?php

namespace App\Http\Livewire\User;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class UserList extends Component
{
    use WithPagination;

    public $id_user;
    public $showFormModal = false;

    public $filter = [
        'noofitem' => 10
    ];

    protected $listeners = [
        'refreshParent' => '$refresh',
        'delete',
    ];

    public function selectItem($id_user, $action)
    {
        $this->id_user = $id_user;

        if ($action === "update") {
            // $this->dispatch('getModelId', $this->id_user); // Trigger form to populate
        }

        if ($action === 'delete') {
            $this->dispatch('confirm-delete');
        }
    }

    public function delete()
    {
        $user = User::find($this->id_user);

        if (!$user) {
            $this->dispatch('alert', type: 'error', message: 'User not found.');
            return;
        }

        $user->delete();
        $this->dispatch('alert', type: 'success', message: 'User deleted successfully.');
    }

    public function render()
    {
        $users = User::orderBy('created_at', 'desc')
            ->paginate($this->filter['noofitem']);

        return view('livewire.user.user-list', [
            'users' => $users,
            'selectedUserId' => $this->id_user,
        ]);
    }
}
