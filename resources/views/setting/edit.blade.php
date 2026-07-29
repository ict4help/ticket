<x-app-layout>

	<x-slot:right>
	    @if(auth()->user()->isAdmin() || auth()->user()->isAgent()) 
            @include('containers.user_online')
        @endif
	</x-slot:right>

    @php
        $currentVersion = \App\Helpers\AppVersionHelper::getAppVersion();
        $updateCheck  = \App\Helpers\AppVersionHelper::getRemoteVersion();
    @endphp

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
                       data-target="useraction">
                        <i class="bi bi-people me-2"></i> {{ __('UserAction') }}
                    </a>

                    <a href="#" class="list-group-item list-group-item-action"
                       data-target="update">
                        <i class="bi bi-paperclip me-2"></i> {{ __('Update') }}
                        @if ($updateCheck['latest_version'] > $updateCheck['client_version'])
                        🔔
                        @endif
                    </a>

                    <!-- <a href="#" class="list-group-item list-group-item-action"
                       data-target="notifications">
                        <i class="bi bi-bell me-2"></i> {{ __('Notifications') }}
                    </a> -->                    

                    <a href="#" class="list-group-item list-group-item-action"
                       data-target="maintenance">
                        <i class="bi bi-tools me-2"></i> {{ __('Maintenance') }}
                    </a>

                    <a href="#" class="list-group-item list-group-item-action"
                       data-target="applog">
                        <i class="bi bi-tools me-2"></i> {{ __('App Logs') }}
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

                        {{-- SECURITY --}}
                        <div class="settings-page d-none" id="security">
                            <h4 class="mb-4">{{ __('Security') }}</h4><hr>
                            @include('setting.security')
                        </div>

                        {{-- USERACTION --}}
                        <div class="settings-page d-none" id="useraction">
                            <h4 class="mb-4">{{ __('UserAction') }}</h4><hr>
                            @include('setting.useraction')
                        </div>

                        {{-- UPDATE --}}
                        <div class="settings-page d-none" id="update">
                            <h4 class="mb-4">{{ __('Update') }}</h4><hr>
                            @include('setting.update')
                        </div>

                        <!-- {{-- NOTIFICATIONS --}}
                        <div class="settings-page d-none" id="notifications">
                            <h4 class="mb-4">{{ __('Notifications') }}</h4>
                        </div> -->

                        {{-- MAINTENANCE --}}
                        <div class="settings-page d-none" id="maintenance">
                            <h4 class="mb-4">{{ __('Maintenance') }}</h4><hr>
                            @include('setting.maintenance')
                        </div>

                        {{-- APP LOGS --}}
                        <div class="settings-page d-none" id="applog">
                            <h4 class="mb-4">{{ __('App Logs') }}</h4><hr>
                            @include('setting.applogs')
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

    <!-- Check the License -->
    <script>
        const currentLocale = "{{ app()->getLocale() }}"; // Blade passes Laravel's current locale

        document.getElementById('check-license-btn').addEventListener('click', function () {
            fetch("{{ route('license.check') }}")
            // console.log(window.location.pathname)
                .then(res => res.json().then(data => ({ status: res.status, body: data })))
                .then(({ status, body }) => {
                    const el = document.getElementById('license-result');

                    // Format date if available
                    const formatDate = (dateStr) => {
                        try {
                            const date = new Date(dateStr);
                            return new Intl.DateTimeFormat(currentLocale, {
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric'
                            }).format(date);
                        } catch (e) {
                            return dateStr;
                        }
                    };

                    if (status === 200 && body.status === 'Active') {
                        let message = `<span class="text-success">${body.message ?? '✅ {!! __('✅ License is Active') !!}'}</span>`;

                        if (body.expired) {
                            message = `<span class="text-danger">{!! __('❌ The license has expired on ') !!} ${formatDate(body.end_date)}</span>`;
                        } else if (body.expiring_soon) {
                            message += `<br><span class="text-warning">{!! __('⚠️ The license expire soon on ') !!}: ${formatDate(body.end_date)}</span>`;
                        } else if (body.end_date) {
                            message += `<br>{!! __('⚠️ The license is valid until ') !!}: ${formatDate(body.end_date)}`;
                        }

                        el.innerHTML = message;
                    } else if (status === 404 && body.status === 'Inactive') {
                        el.innerHTML = `<span class="text-danger">${body.message ?? '{!! __('❌ License is Invalid') !!}'}</span>`;
                    } else {
                        el.innerHTML = `<span class="text-danger">${body.message ?? '{!! __('❌ Invalid license or server error') !!}'}</span>`;
                    }
                })
                .catch(() => {
                    document.getElementById('license-result').innerHTML =
                        `<span class="text-danger">{!! __('❌ Error checking license. Try again.') !!}</span>`;
                });
        });
    </script>

	@endpush

</x-app-layout>