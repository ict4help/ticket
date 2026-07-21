<x-app-layout>

	<x-slot:right>
	    @include('containers.user_online')
	</x-slot:right>

<div class="row justify-content-center py-2 p-2">

    <form action="{{ route('setting.update', $setting->id) }}" method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="row gx-5">

            {{-- LEFT MENU --}}
            <div class="col-lg-3 mb-4">
                <div class="list-group shadow" id="settingsMenu">
                    <a href="#" class="list-group-item list-group-item-action active"
                       data-target="general">
                        <i class="bi bi-gear me-2"></i> {{ __('General') }}
                    </a>

                    <a href="#" class="list-group-item list-group-item-action"
                       data-target="email">
                        <i class="bi bi-envelope me-2"></i> {{ __('Email') }}
                    </a>

                    <a href="#" class="list-group-item list-group-item-action"
                       data-target="security">
                        <i class="bi bi-shield-lock me-2"></i> {{ __('Security') }}
                    </a>

                    <a href="#" class="list-group-item list-group-item-action"
                       data-target="tickets">
                        <i class="bi bi-ticket-perforated me-2"></i> {{ __('Tickets') }}
                    </a>                    

                    <a href="#" class="list-group-item list-group-item-action"
                       data-target="customers">
                        <i class="bi bi-people me-2"></i> {{ __('Customers') }}
                    </a>

                    <a href="#" class="list-group-item list-group-item-action"
                       data-target="attachments">
                        <i class="bi bi-paperclip me-2"></i> {{ __('Attachments') }}
                    </a>

                    <a href="#" class="list-group-item list-group-item-action"
                       data-target="notifications">
                        <i class="bi bi-bell me-2"></i> {{ __('Notifications') }}
                    </a>                    

                    <a href="#" class="list-group-item list-group-item-action"
                       data-target="maintenance">
                        <i class="bi bi-tools me-2"></i> {{ __('Maintenance') }}
                    </a>

                    <a href="#" class="list-group-item list-group-item-action"
                       data-target="about">
                        <i class="bi bi-info-circle me-2"></i> {{ __('About') }}
                    </a>
                </div>
            </div>

            {{-- RIGHT CONTENT --}}
            <div class="col-lg-9">

                <div class="card shadow">
                    <div class="card-body">

                        {{-- GENERAL --}}
                        <div class="settings-page" id="general">
                            <h4 class="mb-4">{{ __('General') }}</h4><hr>
                            @include('setting.general')
                        </div>

                        {{-- EMAIL --}}
                        <div class="settings-page d-none" id="email">
                            <h4 class="mb-4">{{ __('Email') }}</h4><hr>
                            @include('setting.email')
                        </div>

                        {{-- TICKETS --}}
                        <div class="settings-page d-none" id="tickets">
                            <h4 class="mb-4">{{ __('Tickets') }}</h4>
                        </div>

                        {{-- SECURITY --}}
                        <div class="settings-page d-none" id="security">
                            <h4 class="mb-4">{{ __('Security') }}</h4>
                        </div>

                        {{-- CUSTOMERS --}}
                        <div class="settings-page d-none" id="customers">
                            <h4 class="mb-4">{{ __('Customers') }}</h4>
                        </div>

                        {{-- ATTACHMENTS --}}
                        <div class="settings-page d-none" id="attachments">
                            <h4 class="mb-4">{{ __('Attachments') }}</h4>
                        </div>

                        {{-- NOTIFICATIONS --}}
                        <div class="settings-page d-none" id="notifications">
                            <h4 class="mb-4">{{ __('Notifications') }}</h4>
                        </div>

                        {{-- MAINTENANCE --}}
                        <div class="settings-page d-none" id="maintenance">
                            <h4 class="mb-4">{{ __('Maintenance') }}</h4>
                        </div>

                        {{-- ABOUT --}}
                        <div class="settings-page d-none" id="about">
                            <h4 class="mb-4">{{ __('About') }}</h4><hr>
                            @include('setting.about')
                        </div>
                    </div>

                    <div class="card-footer text-end">
                        <button class="btn btn-primary">
                            {{ __('Save Settings') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </form>

</div>

	@push('scripts')

	<script>
	document.querySelectorAll('#settingsMenu a').forEach(function(item){
	    item.addEventListener('click', function(e){
	        e.preventDefault();
	        document.querySelectorAll('#settingsMenu a').forEach(function(link){
	            link.classList.remove('active');
	        });
	        this.classList.add('active');
	        document.querySelectorAll('.settings-page').forEach(function(page){
	            page.classList.add('d-none');
	        });
	        document.getElementById(this.dataset.target).classList.remove('d-none');
	    });
	});
	</script>

	@endpush

</x-app-layout>