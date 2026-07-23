<div class="row g-3 p-2">
    <div class="card-body">            
            <div class="col-md-12 mb-4">
                <label class="form-label">{{ __('UserAction Status') }}</label>
                <div class="text-muted">Record the UserAction activity on the Application</div>
                <select class="form-select" name="useraction_status" id="useractionStatus">
                    @php
                        $useractionstatuses = ['Enabled', 'Disabled'];
                    @endphp
                    @foreach ($useractionstatuses as $useractionstatus)
                        <option value="{{ $useractionstatus }}" {{ $setting->useraction_status === $useractionstatus ? 'selected' : '' }}>{{ __($useractionstatus) }}</option>
                    @endforeach            
                </select>
            </div>
        </div>
    </div>
</div>