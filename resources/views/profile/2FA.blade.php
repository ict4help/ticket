<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Two Factor Authentication') }}
        </h2>
    </header>

{{-- STEP 1: NOT ENABLED --}}
@if (!auth()->user()->two_factor_secret)

    <form method="POST" action="{{ route('two-factor.enable') }}">
        @csrf
        <button type="submit" class="btn btn-success">
            {{ __('Enable') }} {{ __('2FA') }}
        </button>
    </form>

{{-- STEP 2: ENABLED BUT NOT CONFIRMED --}}
@elseif (!auth()->user()->two_factor_confirmed_at)

    <div class="mt-4">
        <h3>{{ __('Scan QR Code') }}</h3>

        <p>{{ __('Use Authenticator') }}</p>

        {{-- ✅ QR CODE GOES HERE --}}
        <div class="mt-3">
            {!! auth()->user()->twoFactorQrCodeSvg() !!}
        </div>

        {{-- CONFIRM CODE --}}
        <form method="POST" action="{{ route('two-factor.confirm') }}" class="mt-4">
            @csrf

            <input type="text" name="code" placeholder="123456">

            <button type="submit">
                Confirm
            </button>
        </form>
    </div>

{{-- STEP 3: ENABLED + CONFIRMED --}}
@else

    <p class="text-green-600">{{ __('2FA Enabled') }}</p>

    <form method="POST" action="{{ route('two-factor.disable') }}">
        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-danger">
            {{ __('Disable') }} {{ __('2FA') }}
        </button>
    </form>

@endif