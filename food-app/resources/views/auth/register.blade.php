<x-guest-layout>
<div class="auth-heading">
    <span class="eyebrow">YOUR NEXT GOOD THING STARTS HERE</span>
    <h2>Create account<span class="brand-period">.</span></h2>
    <p>Sign up once, and your cart will be right here whenever you return.</p>
</div>

<form method="POST" action="{{ route('register') }}" class="auth-form">
    @csrf

    <div>
        <x-input-label for="name" :value="__('Your name')" />
        <x-text-input id="name" class="auth-input" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="e.g. Alex Morgan" />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="email" :value="__('Email address')" />
        <x-text-input id="email" class="auth-input" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="you@example.com" />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="password" :value="__('Password')" />
        <x-text-input id="password" class="auth-input" type="password" name="password" required autocomplete="new-password" placeholder="At least 8 characters" />
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="password_confirmation" :value="__('Confirm password')" />
        <x-text-input id="password_confirmation" class="auth-input" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Type your password again" />
        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
    </div>

    <p class="role-note">Every new account starts as a customer. We’ll keep your cart saved securely to your account.</p>

    <button class="button button-full auth-submit" type="submit">{{ __('Create my account') }} <span aria-hidden="true">→</span></button>
</form>

<p class="auth-switch">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
</x-guest-layout>
