<x-app-layout>

    @push('styles')
        @include('partials.stylesheets_ticket')
        @include('partials.stylesheets_suneditor')  
    @endpush

<x-slot:right>
    @if(auth()->user()->isAdmin() || auth()->user()->isAgent()) 
        @include('containers.user_online')
    @elseif(auth()->user()->isUser())
        @include('containers.note_recent_activity')
    @endif    
</x-slot:right>

<div class="row justify-content-center py-2 p-2">
    <form action="{{ route('article.storeReply', $article) }}" method="POST" enctype="multipart/form-data" id="ticketForm">
    @csrf
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                    {{ __('Article | Reply') }}
                    <div>
                        T#{{ $article->ticket_number }}
                        <x-header-back />
                    </div>
                </div>

                <div class="card-body">
                    <div class="p-4 border-bottom">
                        <div class="row g-3">
                            <div class="col-lg-8">
                                <label class="form-label">{{ __('Owner') }}</label>
                                <input type="text" value="{{ Auth::user()->name }}" class="form-control" readonly>
                                <input type="text" hidden name="owner" value="{{ Auth::user()->id }}">
                                <!-- <select name="owner" class="form-select">
                                    <option value="{{ Auth::user()->id }}">{{ Auth::user()->name }}</option>
                                </select> -->
                            </div>

                            <div class="col-lg-4">
                                <label class="form-label">{{ __('Status') }}</label>
                                <input type="text" name="title" value="{{ __('Draft') }}" class="form-control" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="p-4">
                        <div class="row align-items-center mb-3">
                            <div class="col-md-2">
                                <label class="form-label mb-0">{{ __('From') }}</label>
                            </div>
                            <div class="col-md-10">
                                <input type="email" name="a_from" value="{{ $aFrom }}" class="form-control" readonly>
                            </div>
                        </div>

                        <div class="row align-items-center mb-3">
                            <div class="col-md-2">
                                <label class="form-label mb-0">{{ __('To') }}</label>
                            </div>

                            <div class="col-md-10">
                                <div class="d-flex align-items-center gap-2">
                                    <input type="email" name="a_to" value="{{ $article->a_from }}" class="form-control" placeholder="One email allowed" readonly>
                                    <button type="button" class="btn btn-sm btn-light" id="showCC">{{ __('CC') }}</button>
                                    <button type="button" class="btn btn-sm btn-light" id="showBCC">{{ __('BCC') }}</button>
                                </div>
                            </div>
                        </div>

                        <div class="row align-items-center mb-3 d-none" id="ccRow">
                            <div class="col-md-2">
                                <label class="form-label mb-0">{{ __('CC') }}</label>
                            </div>
                            <div class="col-md-10">
                                @php
                                    $selectedCc = old('a_cc', $article->a_cc ? explode(',', $article->a_cc) : []);
                                @endphp

                                <select id="a_ccArticle" name="a_cc[]" multiple>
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
                                <label class="form-label mb-0">{{ __('BCC') }}</label>
                            </div>

                            <div class="col-md-10">
                                @php
                                    $selectedBcc = old('a_bcc', $article->a_bcc ? explode(',', $article->a_bcc) : []);
                                @endphp

                                <select id="a_bccArticle" name="a_bcc[]" multiple>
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
                            <label class="form-label">{{ __('Subject') }}</label>
                            <input type="text" name="a_subject" value="{{ $article->a_subject }}" class="form-control" readonly>
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="aBody">{{ __('Message') }}</label>
                            <textarea id="aBody" class="form-control suneditor shadow" aria-label="aBody">{!! old('a_body') !!}</textarea>
                            <input type="hidden" id="aBody_hidden" name="a_body" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('Attachments') }}</label>

                            <div id="attachmentsContainer">
                                <div class="input-group mb-2 attachment-row">
                                    <input type="file" name="attachments[]" class="form-control">
                                    <button type="button" class="btn btn-outline-success" id="addAttachment">
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer border-top bg-light px-4 py-3">
                    <div class="d-flex justify-content-between align-items-center">

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_html" name="is_html" value="1" checked>
                            <label class="form-check-label" for="is_html">{{ __('Send as HTML') }}</label>
                        </div>

                        <div class="btn-group">
                            <button type="submit" name="action" value="Send" class="btn btn-success"><i class="bi bi-send me-1"></i>{{ __('Save & Send') }}</button>
                            <button type="submit" name="action" value="Draft" class="btn btn-warning"><i class="bi bi-file-earmark me-1"></i>{{ __('Save & Draft') }}</button>
                            <a href="{{ route('ticket.show', $article->ticket_id) }}" class="btn btn-danger"><i class="bi bi-x-lg me-1"></i>{{ __('Cancel') }}</a>
                        </div>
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