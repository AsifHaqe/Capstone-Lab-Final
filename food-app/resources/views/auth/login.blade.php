<x-guest-layout>
<div class="auth-heading">
    <span class="eyebrow">WELCOME BACK</span>
    <h2>Log in<span class="brand-period">.</span></h2>
    <p>Good to see you again. Your next favorite is waiting.</p>
</div>

<x-auth-session-status class="auth-status" :status="session('status')" />

<form method="POST" action="{{ route('login') }}" class="auth-form">
    @csrf

    <div>
        <x-input-label for="email" :value="__('Email address')" />
        <x-text-input id="email" class="auth-input" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="you@example.com" />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <div>
        <div class="password-label-row">
            <x-input-label for="password" :value="__('Password')" />
            @if (Route::has('password.request'))
                <a class="form-link" href="{{ route('password.request') }}">{{ __('Forgot password?') }}</a>
            @endif
        </div>
        <x-text-input id="password" class="auth-input" type="password" name="password" required autocomplete="current-password" placeholder="Enter your password" />
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    <label class="remember-row" for="remember_me">
        <input id="remember_me" type="checkbox" name="remember">
        <span>{{ __('Keep me logged in') }}</span>
    </label>

    <button class="button button-full auth-submit" type="submit">{{ __('Log in to your account') }} <span aria-hidden="true">→</span></button>
</form>

<p class="auth-switch">New around here? <a href="{{ route('register') }}">Create an account</a></p>
</x-guest-layout>
