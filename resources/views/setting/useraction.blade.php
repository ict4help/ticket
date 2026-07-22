<div class="row g-3 p-2">
    <div class="card-body">
        <div class="row p-3">
            <div class="col-sm-12 mb-4">
                <label class="input-group mb-1" for="useractionChangesLenght">{{ __('UserAction Cjanges Lenght') }}</label>
                <div class="text-muted">Choose the characters lenght of the changes column value in the UserAction table (min 0 and max 100 char.)</div>
                <input type="number" min="10" max="100" name="useraction_changes_length" value="{{ old('useraction_changes_length', $setting->useraction_changes_length) }}" id="useractionChangesLenght" class="form-control" aria-label="useractionChangesLenght">
            </div>
            
            <div class="col-md-12 mb-4">
                <label class="form-label">{{ __('UserAction Status') }}</label>
                <div class="text-muted">Activate the records in UserAction table</div>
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