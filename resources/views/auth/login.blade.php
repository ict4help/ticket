<x-guest-layout>

    <!-- Session Status -->
    <x-auth-session-status class="alert alert-success mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div class="mb-3">
            <x-input-label
                for="email"
                :value="__('Email')"
                class="form-label"
            />

            <x-text-input
                id="email"
                class="form-control"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
            />

            <x-input-error
                :messages="$errors->get('email')"
                class="text-danger small mt-1"
            />
        </div>

        <!-- Password -->
        <div class="mb-3">
            <x-input-label
                for="password"
                :value="__('Password')"
                class="form-label"
            />

            <x-text-input
                id="password"
                class="form-control"
                type="password"
                name="password"
                required
                autocomplete="current-password"
            />

            <x-input-error
                :messages="$errors->get('password')"
                class="text-danger small mt-1"
            />
        </div>

        <!-- Remember Me -->
        <div class="form-check mb-4">
            <input
                id="remember_me"
                type="checkbox"
                class="form-check-input"
                name="remember">

            <label class="form-check-label" for="remember_me">
                {{ __('Remember me') }}
            </label>
        </div>

        <!-- Buttons -->
        <div class="d-flex justify-content-between align-items-center">
            <x-primary-button class="btn btn-dark">
                {{ __('Log in') }}
            </x-primary-button>

            @if (Route::has('password.request'))
                <a
                    href="{{ route('password.request') }}"
                    class="text-decoration-none">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

    </form>

</x-guest-layout>