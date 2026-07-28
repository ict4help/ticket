<x-app-layout>

    @push('styles')
        @if(auth()->user()->isAdmin() || auth()->user()->isAgent()) 
            @include('containers.user_online')
        @endif
        @include('partials.stylesheets_suneditor')  
    @endpush

    <x-slot:right>
        @include('containers.user_online')
    </x-slot:right>

    <div class="row justify-content-center py-2 p-2">
        <form action="{{ route('ticket.store') }}" method="POST" enctype="multipart/form-data" id="ticketForm">
        @csrf
            <div class="col-md-12">
                <div class="card shadow">
                    <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                        {{ __('New Ticket') }}
                        <x-header-back />
                    </div>

                    <div class="card-body">
                        <div class="p-4 border-bottom">
                            <div class="row g-3">
                                <div class="col-lg-6">
                                    <label class="form-label">{{ __('Title') }}</label>
                                    <input type="text" name="title" value="{{ old('title') }}" class="form-control form-control-lg" required>
                                </div>

                                <div class="col-lg-4">
                                    <label class="form-label">{{ __('Owner') }}</label>
                                    <input type="text" value="{{ Auth::user()->name }}" class="form-control form-control-lg" readonly>
                                    <input type="text" hidden name="owner" value="{{ Auth::user()->id }}">
                                    <!-- <select name="owner" class="form-select">
                                        <option value="{{ Auth::user()->id }}">{{ Auth::user()->name }}</option>
                                    </select> -->
                                </div>

                                <div class="col-lg-2">
                                    <label class="form-label">{{ __('Priority') }}</label>
                                    <select name="priority" class="form-select">
                                        <option value="Critical">{{ __('Critical') }}</option>
                                        <option value="High">{{ __('High') }}</option>
                                        <option value="Medium" selected>{{ __('Medium') }}</option>
                                        <option value="Low">{{ __('Low') }}</option>  
                                    </select>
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
                                        @php
                                            $selectedTo = old('a_to', []);
                                        @endphp

                                        @if(auth()->user()->role === 'Admin' || auth()->user()->role === 'Agent')

                                            <select id="a_toTicket" name="a_to[]" multiple class="w-100">
                                                <!-- <option value="">{{ __('Select customer...') }}</option> -->

                                                {{-- Existing customers --}}
                                                @foreach($customers as $customer)
                                                    <option value="{{ $customer->email }}" @selected($customer->email === $selectedTo)>
                                                        {{ $customer->email }}
                                                    </option>
                                                @endforeach

                                                {{-- Email entered manually which is not yet a customer --}}
                                                @foreach($selectedTo as $email)
                                                @unless($customers->contains('email', $email))
                                                    <option value="{{ $email }}" selected>
                                                        {{ $email }}
                                                    </option>
                                                @endunless
                                            @endforeach
                                            </select>
                                        @else
                                            <input type="text" class="form-control" name="a_to[]" value="{{ $appSetting->appemail }}" readonly>
                                        @endif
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
                                        $selectedCc = old('a_cc', []);
                                    @endphp

                                    @if(auth()->user()->role === 'Admin' || auth()->user()->role === 'Agent')

                                        <select id="a_ccTicket" name="a_cc[]" multiple>
                                            {{-- Existing customers --}}
                                            @foreach($customers as $customer)
                                                <option value="{{ $customer->email }}"
                                                    @selected(in_array($customer->email, $selectedCc))>
                                                    {{ $customer->email }}
                                                </option>
                                            @endforeach

                                            {{-- Manually entered emails --}}
                                            @foreach($selectedCc as $email)
                                                @unless($customers->contains('email', $email))
                                                    <option value="{{ $email }}" selected>
                                                        {{ $email }}
                                                    </option>
                                                @endunless
                                            @endforeach
                                        </select>

                                    @else
                                        <input id="a_ccTicketUser" name="a_cc[]" class="form-control" value="{{ implode(',', $selectedCc) }}">
                                    @endif
                                </div>
                            </div>

                            <div class="row align-items-center mb-3 d-none" id="bccRow">
                                <div class="col-md-2">
                                    <label class="form-label mb-0">{{ __('BCC') }}</label>
                                </div>

                                <div class="col-md-10">
                                    @php
                                        $selectedBcc = old('a_bcc', []);
                                    @endphp

                                    @if(auth()->user()->role === 'Admin' || auth()->user()->role === 'Agent')

                                        <select id="a_bccTicket" name="a_bcc[]" multiple>
                                            {{-- Existing customers --}}
                                            @foreach($customers as $customer)
                                                <option value="{{ $customer->email }}" @selected(in_array($customer->email, $selectedBcc))>
                                                    {{ $customer->email }}
                                                </option>
                                            @endforeach

                                            {{-- Emails entered manually which are not yet customers --}}
                                            @foreach($selectedBcc as $email)
                                                @unless($customers->contains('email', $email))
                                                    <option value="{{ $email }}" selected>
                                                        {{ $email }}
                                                    </option>
                                                @endunless
                                            @endforeach
                                        </select>
                                    @else
                                        <input id="a_bccTicketUser" name="a_bcc[]" class="form-control" value="{{ implode(',', $selectedBcc) }}">
                                    @endif
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('Subject') }}</label>
                                <input type="text" name="a_subject" value="{{ old('a_subject') }}" class="form-control" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="aBody">{{ __('Message') }}</label>
                                <textarea id="aBody" class="form-control suneditor" aria-label="aBody">{!! old('a_body') !!}</textarea>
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
                                <button type="submit" name="action" value="Draft" class="btn btn-secondary"><i class="bi bi-file-earmark me-1"></i>{{ __('Save Draft') }}</button>
                                <a href="{{ route('ticket.index') }}" class="btn btn-danger"><i class="bi bi-x-lg me-1"></i>{{ __('Cancel') }}</a>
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