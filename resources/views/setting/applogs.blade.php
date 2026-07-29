<div class="row g-3 p-2">
    <div class="card-header">
        <form action="{{ route('run.laravelLogs') }}" method="POST" onsubmit="return confirm('Are you sure you want to run cleanup?');">
            @csrf
            <button type="submit" class="btn btn-sm btn-success">
                {{ __('Clean Apllication Logs') }}
            </button>
        </form>
    </div>
    <div class="card-body">
        <div class="row p-3">
            <div class="card">
                <div class="card-body px-2 p-2">
                    @foreach($appLogs as $appLog)
                        <div>{{ $appLog }}</div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>