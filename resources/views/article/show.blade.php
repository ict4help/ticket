<x-app-layout>

    @push('styles')
        @include('partials.stylesheets_ticket')
        @include('partials.stylesheets_suneditor')  
    @endpush

<x-slot:right>
    @include('containers.user_online')
</x-slot:right>

<div class="row justify-content-center py-2 p-2">
    <div class="bg-white rounded-4 shadow-sm">

        <div class="d-flex bg-dark text-white justify-content-between align-items-center border-bottom px-4 py-3">
            <div>
                <h3 class="mb-0">Article | Edit</h3>
                <small class="text-white">Edit the article and Send it or leave as Draft.</small>
            </div>

            <div>
                T#{{ $article->ticket_number }}
                @if($article->direction === 'Incoming')
                    <a href="{{ route('articles.reply', $article->id) }}" class="btn btn-sm btn-success text-white ms-3">
                        <span class="badge">
                            <i class="bi bi-arrow-right-square"></i>
                        </span>
                        <b>{{ __('Reply') }}</b>
                    </a>
                @else
                @endif
                <x-header-back />
            </div>
        </div>

        <div class="p-4 border-bottom">
            <div class="row g-3">
                <div class="col-lg-6">
                    <label class="form-label">Owner</label>
                    <input type="text" value="{{ Auth::user()->name }}" class="form-control form-control-lg" disabled>
                    <input type="text" hidden name="owner" value="{{ Auth::user()->id }}">
                </div>

                <div class="col-lg-3">
                    <label class="form-label">Priority</label>
                    <input type="text" value="{{ $article->ticket->priority }}" class="form-control form-control-lg" disabled>
                </div>

                <div class="col-lg-3">
                    <label class="form-label">Status</label>
                    <input type="text" value="{{ $article->status }}" class="form-control form-control-lg" disabled>
                </div>
            </div>
        </div>

        <div class="p-4">
            <div class="row align-items-center mb-3">
                <div class="col-md-2">
                    <label class="form-label mb-0">From</label>
                </div>
                <div class="col-md-10">
                    <input type="email" name="a_from" value="{{ $aFrom }}" class="form-control" disabled>
                </div>
            </div>

            <div class="row align-items-center mb-3">
                <div class="col-md-2">
                    <label class="form-label mb-0">To</label>
                </div>

                <div class="col-md-10">
                    <input type="email" name="a_to" value="{{ $article->a_to }}" class="form-control" disabled>
                </div>
            </div>

            <div class="row align-items-center mb-3">
                <div class="col-md-2">
                    <label class="form-label mb-0">CC</label>
                </div>
                <div class="col-md-10">
                    <input type="text" class="form-control" value="{{ $article->a_cc }}" disabled>
                </div>
            </div>

            <div class="row align-items-center mb-3 d-none" id="bccRow">
                <div class="col-md-2">
                    <label class="form-label mb-0">BCC</label>
                </div>

                <div class="col-md-10">
                    <input type="text" class="form-control" value="{{ $article->a_bcc }}" disabled>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Subject</label>
                <input type="text" name="a_subject" value="{{ $article->a_subject }}" class="form-control" disabled>
            </div>

            <div class="mb-4">
                <label class="form-label" for="aBody">Message Body</label>
                <textarea id="aBody" class="form-control suneditor" aria-label="aBody">{!! old('a_body', $body) !!}</textarea>
                <input type="hidden" id="aBody_hidden" name="a_body" disabled>
            </div>

            @if($attachments->isNotEmpty())
                <div class="mb-3">
                    <label class="form-label">Attachments</label>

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

        <div class="border-top bg-light px-4 py-3">
            <div class="d-flex justify-content-between align-items-center">

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="is_html" name="is_html" value="1" disabled {{ $article->is_html == 1 ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_html">Send as HTML</label>
                </div>

                <div class="btn-group">
                    <a href="{{ route('articles.reply', $article->id) }}" class="btn btn-success"><i class="bi bi-x-lg me-1"></i>Reply</a>
                    <a href="{{ route('ticket.show', $article->ticket->id) }}" class="btn btn-danger"><i class="bi bi-x-lg me-1"></i>Cancel</a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    @include('partials.javascripts_suneditor')
    @include('partials.javascripts_ticket')

    <!-- Initialize SunEditor for all textareas -->
    <!-- Without this we get <The invalid form control with name=a_body is not focusable.> -->
    <script>
        const fields = [
            { textarea: 'aBody', hidden: 'aBody_hidden', content: {!! json_encode(old('a_body')) !!} },
        ];
    </script>
@endpush

</x-app-layout>