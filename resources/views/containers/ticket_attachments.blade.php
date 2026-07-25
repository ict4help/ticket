<div class="row justify-content-center py-2 p-2">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="mb-0 fw-semibold">{{ __('Ticket Attachments') }}</h5>
                        <small class="text-muted">{{ __('Files attached in the Articles of this Ticket') }}</small>
                    </div>

                    <i class="bi bi-paperclip fs-3 text-success"></i>
                </div>
                @if($attachments->isNotEmpty())
                    <div class="mb-3">
                        @foreach($attachments as $attachment)
                            <div class="d-flex justify-content-between align-items-center border rounded px-3 py-2 mb-2">
                                <div>
                                    <i class="fas fa-paperclip me-2"></i>
                                    {{ $attachment->original_name }}
                                    <small class="text-muted">
                                        ({{ number_format($attachment->size / 1024, 1) }} KB)
                                    </small>
                                </div>

                                <div>
                                    <a href="{{ route('attachments.download', $attachment) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-download"></i>
                                    </a>

                                    <a href="{{ route('attachments.download', $attachment) }}">
                                        {{ $attachment->original_name }}
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
                