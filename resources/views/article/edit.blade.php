<x-app-layout>

    @push('styles')
        @include('partials.stylesheets_ticket')
        @include('partials.stylesheets_suneditor')  
    @endpush

<x-slot:right>
    @if(auth()->user()->isAdmin() || auth()->user()->isAgent()) 
        @include('containers.user_online')
    @endif
    @include('containers.ticket_details')
    @include('containers.note_recent_activity')
</x-slot:right>

<div class="row justify-content-center py-2 p-2">
    <form enctype="multipart/form-data" method="POST" action="{{ route('article.update', $article->id) }}" id="ticketForm">
    @csrf
    @method('PUT')
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                    Article ID: {{ $article->id }} | Edit
                    <div>
                        T#{{ $article->ticket_number }}
                        <x-header-back />
                    </div>
                </div>

                <div class="card-body">
                    <div class="p-4 border-bottom">
                        <div class="row g-3">
                            <div class="col-lg-6">
                                <label class="form-label">{{ __('Owner') }}</label>
                                <input type="text" value="{{ Auth::user()->name }}" class="form-control" readonly>
                                <input type="text" hidden name="owner" value="{{ Auth::user()->id }}">
                            </div>

                            <div class="col-lg-3">
                                <label class="form-label">{{ __('Priority') }}</label>
                                <input type="text" value="{{ $article->ticket->priority }}" class="form-control" readonly>
                            </div>

                            <div class="col-lg-3">
                                <label class="form-label">{{ __('Status') }}</label>
                                <input type="text" name="status" value="{{ $article->status }}" class="form-control" readonly>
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
                                <label class="form-label mb-0">{{ __('From') }}</label>
                            </div>
                            <div class="col-md-10">
                                <input type="email" name="a_from" value="{{ $appSetting->appemail }}" class="form-control" readonly>
                            </div>
                        </div>

                        <div class="row align-items-center mb-3">
                            <div class="col-md-2">
                                <label class="form-label mb-0">{{ __('To') }}</label>
                            </div>

                            <div class="col-md-10">
                                <div class="d-flex align-items-center gap-2">
                                    <input type="email" name="a_to" value="{{ $article->a_to }}" class="form-control" placeholder="One email allowed" readonly>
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

                                    @unless(auth()->user()->isUser())
                                        @foreach($customers as $customer)
                                            <option value="{{ $customer->email }}" @selected(in_array($customer->email, $selectedCc))>
                                                {{ $customer->email }}
                                            </option>
                                        @endforeach
                                    @endunless

                                    {{-- Emailurile deja selectate (funcționează și pentru User) --}}
                                    @foreach($selectedCc as $email)
                                        @if(auth()->user()->isUser() || !$customers->contains('email', $email))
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
                                    $selectedBCc = old('a_bcc', $article->a_bcc ? explode(',', $article->a_bcc) : []);
                                @endphp

                                <select id="a_bccArticle" name="a_bcc[]" multiple>

                                    @unless(auth()->user()->isUser())
                                        @foreach($customers as $customer)
                                            <option value="{{ $customer->email }}" @selected(in_array($customer->email, $selectedBCc))>
                                                {{ $customer->email }}
                                            </option>
                                        @endforeach
                                    @endunless

                                    {{-- Emailurile deja selectate (funcționează și pentru User) --}}
                                    @foreach($selectedBCc as $email)
                                        @if(auth()->user()->isUser() || !$customers->contains('email', $email))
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
                            <label class="form-label" for="aBody">{{ __('Message Body') }}</label>
                            <textarea id="aBody" class="form-control suneditor" aria-label="aBody">{!! old('a_body', $body) !!}</textarea>
                            <input type="hidden" id="aBody_hidden" name="a_body" required>
                        </div>                        

                        <div class="mb-3">
                            <label class="form-label">{{ __('Add attachments') }}</label>
                            <input type="file" name="attachments[]" class="form-control" multiple>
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
                            <button type="submit" name="action" value="Send" class="btn btn-success"><i class="bi bi-send me-1"></i>{{ __('Update & Send') }}</button>
                            <button type="submit" name="action" value="Draft" class="btn btn-secondary"><i class="bi bi-file-earmark me-1"></i>{{ __('Save Draft') }}</button>
                            <a href="{{ route('ticket.show', $article->ticket->id) }}" class="btn btn-danger"><i class="bi bi-x-lg me-1"></i>{{ __('Cancel') }}</a>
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