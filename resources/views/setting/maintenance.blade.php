<div class="row g-3 p-2">
    <div class="card-body">
        <div class="row p-3">
            <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
                <form action="{{ route('run.updateCleanup') }}" method="POST" onsubmit="return confirm('Are you sure you want to run cleanup?');">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger">
                        {{ __('Run Update Cleanup Logs') }}
                    </button>
                </form>

                <form action="{{ route('run.laravelLogs') }}" method="POST" onsubmit="return confirm('Are you sure you want to run cleanup?');">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger">
                        {{ __('Run Apllication Logs') }}
                    </button>
                </form>

                <form action="{{ route('run.runArtisanCommands') }}" method="POST" onsubmit="return confirm('Are you sure you want to run cleanup?');">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger">
                        {{ __('Run Artisan Commands') }}
                    </button>
                </form>

                <form action="{{ route('run.runAllCleanupCommands') }}" method="POST" onsubmit="return confirm('Are you sure you want to run cleanup?');">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger">
                        {{ __('Run All Commands - Updates, Logs, Artisan') }}
                    </button>
                </form> 
            </div><hr>

            <div class="col-md-6 mb-3">
                <label class="form-label">{{ __('Application Status') }}</label>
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
        </div>
    </div>
</div>