<div class="row justify-content-center py-2 p-2">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="mb-0 fw-semibold">{{ __('Online Users') }}</h5>
                        <small class="text-muted">{{ __('Currently active') }}</small>
                    </div>

                    <i class="bi bi-broadcast fs-3 text-success"></i>
                </div>

                @forelse($usersOnlineStatus as $user)
                    <div class="d-flex align-items-center py-2 @unless($loop->last) border-bottom @endunless">

                        <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center me-3"
                             style="width:42px; height:42px;">
                            <i class="bi bi-person text-secondary"></i>
                        </div>

                        <div class="flex-grow-1">
                            <div class="fw-semibold">
                                {{ $user->name }}
                            </div>

                            <small class="text-muted">
                                {{ $user->onlineStatus->last_seen_at }}
                            </small>
                        </div>

                        <span class="badge rounded-pill bg-success">
                            {{ __('Online') }}
                        </span>

                    </div>
                @empty

                    <div class="text-center py-5">
                        <i class="bi bi-person-x fs-1 text-muted"></i>

                        <p class="text-muted mb-0 mt-3">
                            {{ __('No users are currently online.') }}
                        </p>
                    </div>

                @endforelse

            </div>
        </div>
    </div>
</div>