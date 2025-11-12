<?php

use Illuminate\Auth\Events\PasswordResetLinkSent;
use Illuminate\Support\Facades\Password;

use function Livewire\Volt\layout;
use function Livewire\Volt\state;

layout('livewire.layout.guest');

state(['email' => '']);

$sendResetLink = function () {
    $this->validate([
        'email' => ['required', 'email'],
    ]);

    $status = Password::sendResetLink($this->all());

    if ($status === Password::RESET_LINK_SENT) {
        session()->flash(trans($status));

        event(new PasswordResetLinkSent($this->all()));

        return;
    }

    if ($status === Password::INVALID_USER) {
        $this->addError('email', trans($status));

        return;
    }

    $this->addError('email', trans($status));
};

?>

<div> <h2 class="text-2xl font-bold text-center mb-6">Lupa Password</h2>

    <div class="mb-4 text-sm text-gray-600">
        {{ __('Lupa password Anda? Tidak masalah. Cukup beri tahu kami alamat email Anda dan kami akan mengirimkan link untuk mengatur ulang password baru.') }}
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="sendResetLink">
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="email" id="email" class="block mt-1 w-full" type="email" name="email" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="w-full justify-center">
                {{ __('Kirim Link Reset Password') }}
            </x-primary-button>
        </div>
    </form>
</div>