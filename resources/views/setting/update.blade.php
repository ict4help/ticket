<div id="site-license" class="settings-panel mb-4">
    <div class="card">
        <div class="card-header">🔐 {{ __('License') }} | {{ __('Setting') }}</div>
        <div class="card-body">
            <form enctype="multipart/form-data" method="POST" action="{{ route('setting.update', $setting->id) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="siteLicense" class="form-label">{{ __('License') }}</label>
                    <div class="input-group">
                        <input type="text" name="license" value="{{ $setting->license }}" id="siteLicense" class="form-control" required>
                        <button type="submit" class="btn btn-outline-success">{{ __('Save') }}</button>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="siteLicenseServerPath" class="form-label">{{ __('Server Path') }}</label>
                    <div class="input-group">
                        <input type="text" name="licenseserverpath" value="{{ $setting->licenseserverpath }}" id="siteLicenseServerPath" class="form-control" required>
                        <button type="submit" class="btn btn-outline-success">{{ __('Save') }}</button>
                    </div>
                </div>                       
            </form>            
            <button type="button" id="check-license-btn" class="btn btn-outline-primary">🔍 {{ __('Check License') }}</button>
            <div id="license-result" class="mt-2"></div>
        </div>
    </div>
</div>

<div id="setting-updates" class="settings-panel">
    <div class="card">
        <div class="card-header">{{ __('Updates') }} | {{ __('Setting') }}
            <label class="form-label float-end">
                {{ __('App Version') }}: {{ $updateCheck['client_version'] }}
            </label>
            <form action="{{ route('run.updateCleanup') }}" method="POST" style="display: inline;" class="no-change-detection" onsubmit="return confirm('Are you sure you want to run cleanup?');">
                @csrf
                <i class="bi bi-arrow-right-circle"></i>                
                <button type="submit" class="btn btn-sm btn-danger">
                    {{ __('Run Update Cleanup Logs') }}
                </button>
            </form>          

            @if ($updateCheck['latest_version'] > $updateCheck['client_version'])
                <div class="alert alert-info text-center">
                    <strong>{{ __('New Update Available') }} (v{{ $updateCheck['latest_version'] }})</strong><br>
                    <a href="{{ route('update.download') }}" class="btn btn-primary mt-2">
                        {{ __('Download Update ZIP File') }}
                    </a>
                </div>
            @endif           
        </div>
        <div class="card-body">
            <form enctype="multipart/form-data" action="{{ route('update.import') }}" method="POST" class="mt-2 no-change-detection">
                @csrf
                <div class="mb-3">
                    <label for="update_file" class="form-label">{{ __('Upload ZIP') }}</label><span><i class="btn bi bi-exclamation-circle" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('Every Update leave a log in the System and can be seen here. Use the Cron Job to Clear the Updates Logs Automatically every period of time') }}"></i></span>
                    <div class="input-group">
                        <input type="file" name="update_file" id="update_file" class="form-control" accept=".zip" required>
                        <button type="submit" class="btn btn-outline-success" onclick="return confirm('{{__('Upload Confirm')}}');">⬆️ {{ __('Import') }}</button>
                    </div>
                </div>                
            </form>
            @foreach($updatelogs as $updatelog)
                <div>{{ $updatelog }}</div>
            @endforeach
        </div>
    </div>
</div>