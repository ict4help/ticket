<x-app-layout>
    
    <div class="py-2 p-3">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("Profile") }}
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center py-2 p-2 mb-4">
        <div class="col-md-12">
                <div class="row justify-center p-4 g-4 gap-3">
                    <div class="col-md-4 col-sm-12 p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                        <div class="max-w-xl">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-12 p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                        <div class="max-w-xl">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>

                    @if($appSetting->mfastatus == 'Enabled')
                    <div class="col-md-4 col-sm-12 p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                        <div class="max-w-xl">
                            @include('profile.2FA')
                        </div>
                    </div>
                    @endif

                    <div class="col-md-4 col-sm-12 p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                        <div class="max-w-xl">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
          ['email', 'update_password_password', 'update_password_password_confirmation'].forEach(function(id) {
            document.getElementById(id).addEventListener('keypress', function(e) {
              if (e.key === ' ') {
                e.preventDefault();
              }
            });
          });
        </script>
    @endpush

</x-app-layout>
