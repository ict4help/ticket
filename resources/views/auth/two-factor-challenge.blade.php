@extends('layouts.app')

@section('content')

<title>{{ __('general.Profile') }}</title>

<div class="p-2 text-start px-4"> 

    <div class="text-left fs-4" style="margin-left: 90px;">
        <b><i class="bi bi-shield-check"></i> {{ __('Two Factor Authentication')}}</b>
    </div><hr>

    <div class="row justify-content-center">
        <div class="col-md-4 col-offset-2">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <p>Enter the code from your Authenticator Application</p>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('two-factor.login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="siteLicenseServerPath" class="form-label">{{ __('Code') }}</label>
                        <div class="input-group">
                            <input type="text" name="code" class="form-control" placeholder="your code here..." required>
                            <button type="submit" class="btn btn-outline-success">{{ __('Verify') }}</button>
                        </div>
                    </div>
                </form>

                <!-- <div class="text-center"> OR</div>

                <form method="POST" action="{{ route('two-factor.login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="siteLicenseServerPath" class="form-label">{{ __('Recovery Code') }}</label>
                        <div class="input-group">
                            <input type="text" name="recovery_code" class="form-control" placeholder="123456">
                            <button type="submit" class="btn btn-outline-success">{{ __('Verify') }}</button>
                        </div>
                    </div>
                </form> -->
            </div>
        </div>
    </div>
</div>
@endsection