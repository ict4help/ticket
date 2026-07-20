@extends('layouts.app')

@section('content')

<title>{{ __('general.Dashboard') }}</title>

<div class="text-left fs-5" style="margin-left: 90px;"><i class="bi bi-house-door-fill"></i> {{ __('general.Dashboard') }}</h2><div class="float-end">{{ date('Y-m-d')}}</div><hr></div>

<div class="container">
    <div class="text-center text-secondary fs-6">
        <div class="fs-5 mb-4">
            Welcome to MyCar!
        </div>
        <p>Your account is Disabled, but wait for an Admin to change the status.</p>
        </n>You'll be notified by email when the account is ready for use
    </div>
</div>

@endsection