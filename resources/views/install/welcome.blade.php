<x-app-layout>

    <x-slot:right>
        @include('install.sidebar')
    </x-slot:right>

    <header class="container shadow-sm sticky-top mt-2"
            style="background: linear-gradient(135deg, #0d6efd, #6610f2);">
        <div class="container text-center py-4 text-white">
            <h1 class="fw-bold mb-0" style="font-family: Monotype Corsiva; font-size: 8rem;">Allinside</h1>
            <p class="fs-4">Ticket Management System</p>
        </div>
    </header>

    <div class="text-center">
    	<h3>{{ __('WELCOME INSTALLATION') }}</h3>
    	<a href="{{ route('install.step') }}">{{ __('START INSTALLATION') }}</a>
    </div>

</x-app-layout>