<x-guest-layout>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-3">
            <label for="name" class="form-label">
                {{ __('Name') }}
            </label>

            <input
                id="name"
                type="text"
                name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}"
                maxlength="45" pattern="^[a-zA-Z\s]+$" 
                oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" 
                placeholder="{{ __('No numbers or special char...') }}" 
                required
                autofocus
                autocomplete="name">

            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="form-label">
                {{ __('Email') }}
            </label>

            <input
                id="email"
                type="email"
                name="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}"
                oninput="this.value = this.value.toLowerCase().replace(/\s/g, '')"
                required
                autocomplete="username">

            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label">
                {{ __('Password') }}
            </label>

            <input
                id="password"
                type="password"
                name="password"
                class="form-control @error('password') is-invalid @enderror"
                minlength="6" maxlength="20" pattern="^\S+$"
                placeholder="{{ __('6 to 20 char only...') }}"
                required
                autocomplete="new-password">

            @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-4">
            <label for="password_confirmation" class="form-label">
                {{ __('Confirm Password') }}
            </label>

            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                class="form-control @error('password_confirmation') is-invalid @enderror"
                minlength="6" maxlength="20" pattern="^\S+$"
                required
                autocomplete="new-password">

            @error('password_confirmation')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Footer -->
        <div class="d-flex justify-content-between align-items-center">

            <a href="{{ route('login') }}"
               class="text-decoration-none">
                {{ __('Already registered?') }}
            </a>

            <button type="submit" class="btn btn-dark">
                {{ __('Register') }}
            </button>

        </div>

    </form>

</x-guest-layout>