<x-app-layout>

    @push('styles')
        @include('partials.stylesheets_ticket')
        @include('partials.stylesheets_suneditor')  
    @endpush

<x-slot:right>
    @include('containers.user_online')
</x-slot:right>

<div class="row justify-content-center py-2 p-2">
    <form enctype="multipart/form-data" method="POST" action="{{ route('article.update', $article->id) }}" id="ticketForm">
    @csrf
    @method('PUT')
        <div class="bg-white rounded-4 shadow-sm">

            <div class="d-flex justify-content-between align-items-center border-bottom px-4 py-3">
                <div>
                    <h3 class="mb-0">Article ID: {{ $article->id }} | Edit</h3>
                    <small class="text-muted">Edit the article and Send it or leave as Draft.</small>
                </div>

                <div>
                    T#{{ $article->ticket_number }}
                    <x-header-back />
                </div>
            </div>

            <div class="p-4 border-bottom">
                <div class="row g-3">
                    <div class="col-lg-6">
                        <label class="form-label">Owner</label>
                        <input type="text" value="{{ Auth::user()->name }}" class="form-control form-control-lg" readonly>
                        <input type="text" hidden name="owner" value="{{ Auth::user()->id }}">
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label">Priority</label>
                        <input type="text" value="{{ $article->ticket->priority }}" class="form-control form-control-lg" readonly>
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label">Status</label>
                        <input type="text" name="status" value="{{ $article->status }}" class="form-control form-control-lg" readonly>
                        <!-- <select class="form-select" name="status" id="Status" aria-label="Status" required>
                            @php
                                $statuses = ['Draft', 'Send'];
                            @endphp
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" {{ $article->status === $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach            
                        </select> -->
                    </div>
                </div>
            </div>

            <div class="p-4">
                <div class="row align-items-center mb-3">
                    <div class="col-md-2">
                        <label class="form-label mb-0">From</label>
                    </div>
                    <div class="col-md-10">
                        <input type="email" name="a_from" value="{{ $aFrom }}" class="form-control" readonly>
                    </div>
                </div>

                <div class="row align-items-center mb-3">
                    <div class="col-md-2">
                        <label class="form-label mb-0">To</label>
                    </div>

                    <div class="col-md-10">
                        <div class="d-flex align-items-center gap-2">
                            <input type="email" name="a_to" value="{{ $article->a_to }}" class="form-control" placeholder="One email allowed" readonly>
                            <button type="button" class="btn btn-sm btn-light" id="showCC">CC</button>
                            <button type="button" class="btn btn-sm btn-light" id="showBCC">BCC</button>
                        </div>
                    </div>
                </div>

                <div class="row align-items-center mb-3 d-none" id="ccRow">
                    <div class="col-md-2">
                        <label class="form-label mb-0">CC</label>
                    </div>
                    <div class="col-md-10">
                        @php
                            $selectedCc = old('a_cc', $article->a_cc ? explode(',', $article->a_cc) : []);
                        @endphp

                        <select id="a_cc" name="a_cc[]" multiple>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->email }}" @selected(in_array($customer->email, $selectedCc))>
                                    {{ $customer->email }}
                                </option>
                            @endforeach

                            {{-- The emails which are in Article but not in Customer table --}}
                            @foreach($selectedCc as $email)
                                @if(!$customers->contains('email', $email))
                                    <option value="{{ $email }}" selected>{{ $email }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row align-items-center mb-3 d-none" id="bccRow">
                    <div class="col-md-2">
                        <label class="form-label mb-0">BCC</label>
                    </div>

                    <div class="col-md-10">
                        @php
                            $selectedBcc = old('a_bcc', $article->a_bcc ? explode(',', $article->a_bcc) : []);
                        @endphp

                        <select id="a_bcc" name="a_bcc[]" multiple>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->email }}" @selected(in_array($customer->email, $selectedBcc))>
                                    {{ $customer->email }}
                                </option>
                            @endforeach

                            {{-- The emails which are in Article but not in Customer table --}}
                            @foreach($selectedBcc as $email)
                                @if(!$customers->contains('email', $email))
                                    <option value="{{ $email }}" selected>{{ $email }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Subject</label>
                    <input type="text" name="a_subject" value="{{ $article->a_subject }}" class="form-control" readonly>
                </div>

                <div class="mb-4">
                    <label class="form-label" for="aBody">Message Body</label>
                    <textarea id="aBody" class="form-control suneditor" aria-label="aBody">{!! old('a_body', $body) !!}</textarea>
                    <input type="hidden" id="aBody_hidden" name="a_body" required>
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

                <div class="mb-3">
                    <label class="form-label">Add attachments</label>
                    <input type="file" name="attachments[]" class="form-control" multiple>
                </div>
            </div>

            <div class="border-top bg-light px-4 py-3">
                <div class="d-flex justify-content-between align-items-center">

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_html" name="is_html" value="1" checked>
                        <label class="form-check-label" for="is_html">Send as HTML</label>
                    </div>

                    <div class="btn-group">
                        <button type="submit" name="action" value="Send" class="btn btn-success"><i class="bi bi-send me-1"></i>Update & Send</button>
                        <button type="submit" name="action" value="Draft" class="btn btn-secondary"><i class="bi bi-file-earmark me-1"></i>Save Draft</button>
                        <a href="{{ route('ticket.show', $article->ticket->id) }}" class="btn btn-danger"><i class="bi bi-x-lg me-1"></i>Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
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