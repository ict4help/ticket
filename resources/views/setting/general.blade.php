<div class="row g-3 p-2">
    <div class="card-body">
        <div class="row p-3">
            <div class="col-md-6 mb-3">
                <label class="form-label">{{ __('Application Name') }}</label>
                <input type="text" class="form-control" name="appname" value="{{ old('appname', $setting->appname) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">{{ __('Status') }}</label>
                <select class="form-select" name="appstatus" id="appStatus" required>
                    @php
                        $statuses = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" {{ $setting->appstatus === $status ? 'selected' : '' }}>{{ __($status) }}</option>
                    @endforeach            
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">{{ __('License') }}</label>
                <input type="text" class="form-control" name="license" value="{{ old('license', $setting->license) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">{{ __('License Server Path') }}</label>
                <input type="text" class="form-control" name="licenseserverpath" value="{{ old('licenseserverpath', $setting->licenseserverpath) }}" required>
            </div>  

            <div class="col-md-6 mb-3">
                <label class="form-label">{{ __('Application Email') }}</label>
                <input type="email" class="form-control" name="email" value="{{ old('appemail', $setting->appemail) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">{{ __('Timezone') }}</label>
                <select name="timezone" id="timeZone" class="form-select" required>
                    @foreach($timezones as $timezone)
                        <option value="{{ $timezone->zone }}" @selected(old('timezone', $setting->timezone) == $timezone->zone)>
                            {{ $timezone->zone }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">{{ __('CronJob Status') }}</label>
                <select class="form-select" name="cronjobstatus" id="cronjobStatus" required>
                    @php
                        $statuses = ['Enabled', 'Disabled'];
                    @endphp
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" {{ $setting->cronjobstatus === $status ? 'selected' : '' }}>{{ __($status) }}</option>
                    @endforeach            
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Logo Height</label>
                <input type="text" class="form-control" name="logoheight" value="{{ old('logoheight', $setting->logoheight) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Logo Width</label>
                <input type="text" class="form-control" name="logowidth" value="{{ old('logowidth', $setting->logowidth) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">{{ __('Version') }}</label>
                <input type="text" class="form-control" value="{{ old('appversion', $setting->appversion) }}" readonly>
            </div>
        </div>
    </div>
</div>