<?php

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

use function Livewire\Volt\layout;
use function Livewire\Volt\state;

layout('livewire.layout.guest');

state([
    'token' => request()->route('token'),
    'email' => '',
    'password' => '',
    'password_confirmation' => '',
]);

$resetPassword = function () {
    $this->validate([
        'token' => ['required'],
        'email' => ['required', 'email'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    $status = Password::reset(
        $this->all(),
        function ($user, $password) {
            $user->forceFill([
                'password' => Hash::make($password),
                'remember_token' => Str::random(60),
            ])->save();

            event(new PasswordReset($user));
        },
    );

    if ($status === Password::PASSWORD_RESET) {
        session()->flash(trans($status));

        $this->redirect(route('login', absolute: false), navigate: true);

        return;
    }

    if ($status === Password::INVALID_USER) {
        $this->addError('email', trans($status));

        return;
    }

    if ($status === Password::INVALID_TOKEN) {
        $this->addError('email', trans($status));

        return;
    }

    $this->addError('email', trans($status));
};

?>

<div> <h2 class="text-2xl font-bold text-center mb-6">Atur Ulang Password</h2>

    <form wire:submit="resetPassword">
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="email" id="email" class="block mt-1 w-full" type="email" name="email" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input wire:model="password" id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input wire:model="password_confirmation" id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="w-full justify-center">
                {{ __('Reset Password') }}
            </x-primary-button>
        </div>
    </form>
</div>