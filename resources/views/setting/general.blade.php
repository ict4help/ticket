<div class="row g-3 p-2">
    <div class="card-body">
        <div class="row p-3">
            <div class="col-md-6 mb-3">
                <label class="form-label">{{ __('Application Name') }}</label>
                <input type="text" class="form-control" name="appname" value="{{ old('appname', $setting->appname) }}" required>
            </div>            

            <div class="col-md-6 mb-3">
                <label class="form-label">{{ __('Application Email') }}</label>
                <input type="email" class="form-control" name="appemail" value="{{ old('appemail', $setting->appemail) }}" required>
            </div>                       

            <div class="col-md-6 mb-3">
                <label class="form-label">Logo Height</label>
                <input type="number" min="10" max="100" class="form-control" name="logoheight" value="{{ old('logoheight', $setting->logoheight) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Logo Width</label>
                <input type="number" min="10" max="100" class="form-control" name="logowidth" value="{{ old('logowidth', $setting->logowidth) }}" required>
            </div>

            <div class="col-md-3 mb-3">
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
                <label class="form-label">{{ __('Website') }} (used as link in emails)</label>
                <input type="text" name="website" class="form-control" value="{{ old('website', $setting->website) }}">
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">{{ __('Application Version') }}</label>
                <input type="text" class="form-control" value="{{ old('appversion', $setting->appversion) }}" readonly>
            </div>
        </div>
    </div>
</div>