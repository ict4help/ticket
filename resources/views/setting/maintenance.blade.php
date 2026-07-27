<div class="row g-3 p-2">
    <div class="card-body">
        <div class="row p-3">
            <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
                <form action="{{ route('run.updateCleanup') }}" method="POST" onsubmit="return confirm('Are you sure you want to run cleanup?');">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-success">
                        {{ __('Run Update Cleanup Logs') }}
                    </button>
                </form>

                <form action="{{ route('run.laravelLogs') }}" method="POST" onsubmit="return confirm('Are you sure you want to run cleanup?');">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-success">
                        {{ __('Run Apllication Logs') }}
                    </button>
                </form>

                <form action="{{ route('run.runArtisanCommands') }}" method="POST" onsubmit="return confirm('Are you sure you want to run cleanup?');">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-success">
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

            <div class="col-md-12 mb-3">
                <div class="card">
                    <div class="card-header bg-secondary text-white">
                        <label class="form-label">{{ __('CronJob cPanel') }}</label>
                    </div>
                    <div class="card-body">
                        <b>{{ __('Scheduler') }}</b> - schedule:run executes all tasks scheduled in the scheduler founded in route/console.php
                        <input type="text" class="form-control" value="{{ __('* * * * *cd /home2/USER/tms.yourdomain.com && /usr/local/bin/ea-php82 schedule:run >> /home2/allinsid/tmp/ticketScheduler.log 2>&1') }}" disabled>
                        <hr>
                            {{ __('OR one by one') }}
                        <hr>
                        <b>{{ __('Fetch Emails') }}</b> - tickets:fetch-emails runs automatically every minute and stops when empty (replace ea-php82 with the PHP version assigned to your domain where the app is installed).
                        <input type="text" class="form-control" value="{{ __('cd /home2/USER/tms.yourdomain.com && /usr/local/bin/ea-php82 tickets:fetch-emails >> /home2/allinsid/tmp/fetchEmails.log 2>&1') }}" disabled>
                        <b>{{ __('Queue') }}</b> - mail:process-queue runs automatically every minute and stops when empty (replace ea-php82 with the PHP version assigned to your domain where the app is installed).
                        <input type="text" class="form-control" value="{{ __('cd /home2/USER/tms.yourdomain.com && /usr/local/bin/ea-php82 mail:process-queue >> /home2/allinsid/tmp/ticketQueue.log 2>&1') }}" disabled>
                        <b>{{ __('UserOnline') }}</b> - users:offline runs automatically every minute (replace ea-php82 with the PHP version assigned to your domain where the app is installed).
                        <input type="text" class="form-control" value="{{ __('cd /home2/USER/tms.yourdomain.com && /usr/local/bin/ea-php82 artisan users:offline >> /home2/allinsid/tmp/userOnline.log 2>&1') }}" disabled>
                    </div>
                </div>
            </div>

            <div class="col-md-12 mb-3">
                <div class="card">
                    <div class="card-header bg-secondary text-white">
                        <label class="form-label">{{ __('CronJob Windows') }}</label>
                    </div>
                    <div class="card-body">
                        <ul>
                            <li>{{ __('Open Task Scheduler.') }}</li>
                            <li>{{ __('Create Task...') }}</li>
                            <li>{{ __('At Triggers:') }}
                                <ul>
                                    <li>{{ __('New') }}</li>
                                    <li>{{ __('Begin the task: On a schedule') }}</li>
                                    <li>{{ __('Daily') }}</li>
                                    <li>{{ __('Repeat task every: 1 minute') }}</li>
                                    <li>{{ __('For a duration: Indefinitely') }}</li>
                                    <li>{{ __('At Actions: Program/script: C:\wamp64\bin\php\php8.3.4\php.exe (or where your PHP is installed)') }}</li>
                                    <li>{{ __('Arguments: artisan schedule:run (or artisan tickets:fetch-emails / mail:process-queue / artisan users:offline for each and create 3 Tasks') }}</li>
                                    <li>{{ __('Start in: C:\wamp64\www\tms') }}</li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>