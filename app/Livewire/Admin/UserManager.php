<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class UserManager extends Component
{
    use WithPagination;

    public function render()
    {
        $users = User::latest()->paginate(10);
        return view('livewire.admin.user-manager', [
            'users' => $users
        ]);
    }

    // Fungsi untuk mempromosikan/menurunkan admin
    public function toggleAdmin($userId)
    {
        $user = User::find($userId);
        if ($user) {
            // Cegah admin menurunkan status dirinya sendiri
            if ($user->id === auth()->id()) {
                session()->flash('error', 'Anda tidak dapat mengubah status admin Anda sendiri.');
                return;
            }

            $user->is_admin = !$user->is_admin; // Balik statusnya
            $user->save();
            session()->flash('success', 'Status user berhasil diupdate.');
        }
    }

    // Fungsi untuk menghapus user
    public function deleteUser($userId)
    {
        $user = User::find($userId);
        if ($user) {
            // Cegah admin menghapus dirinya sendiri
            if ($user->id === auth()->id()) {
                session()->flash('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
                return;
            }

            $user->delete();
            session()->flash('success', 'User berhasil dihapus.');
        }
    }
}