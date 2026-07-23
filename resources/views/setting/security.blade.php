<div class="row g-3 p-2">
    <div class="card-body">
        <div class="row p-3">
            <div class="col-md-12 mb-3">
                <label class="form-label">{{ __('2FA - Multifactor Authentication') }}</label>
                <div class="text-muted">Activate 2FA on the site to be used by the Users</div>
                <select class="form-select" name="mfastatus" id="mfaStatus">
                    @php
                        $mfastatuses = ['Enabled', 'Disabled'];
                    @endphp
                    @foreach ($mfastatuses as $mfastatus)
                        <option value="{{ $mfastatus }}" {{ $setting->mfastatus === $mfastatus ? 'selected' : '' }}>{{ __($mfastatus) }}</option>
                    @endforeach            
                </select>
            </div>
        </div>
    </div>
</div>