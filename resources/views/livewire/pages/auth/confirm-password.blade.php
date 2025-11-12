<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

use function Livewire\Volt\layout;
use function Livewire\Volt\state;

layout('livewire.layout.guest');

state(['password' => '']);

$confirmPassword = function () {
    $this->validate([
        'password' => ['required', 'string'],
    ]);

    if (! Auth::guard('web')->validate([
        'email' => Auth::user()->email,
        'password' => $this->password,
    ])) {
        throw ValidationException::withMessages([
            'password' => __('auth.password'),
        ]);
    }

    session()->put('auth.password_confirmed_at', time());

    $this->redirect(
        session()->pull('url.intended', route('dashboard', absolute: false)),
        navigate: true
    );
};

?>

<div> <h2 class="text-2xl font-bold text-center mb-6">Konfirmasi Password</h2>

    <div class="mb-4 text-sm text-gray-600">
        {{ __('Ini adalah area aman aplikasi. Harap konfirmasi kata sandi Anda sebelum melanjutkan.') }}
    </div>

    <form wire:submit="confirmPassword">
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input wire:model="password" id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" autofocus />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="ms-4 w-full justify-center">
                {{ __('Confirm') }}
            </x-primary-button>
        </div>
    </form>
</div>