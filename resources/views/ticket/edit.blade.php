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
        @include('containers.ticket_attachments')
        @include('containers.note_recent_activity')    
    </x-slot:right>

    <div class="row justify-content-center py-2 p-2">
        <form enctype="multipart/form-data" method="POST" action="{{ route('ticket.update', $ticket->id) }}" id="ticketForm">
        @csrf
        @method('PUT')
            <div class="col-md-12">
                <div class="card shadow">
                    <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                        Ticket T#{{ $ticket->ticket_number }} | Edit
                        <x-header-back />
                    </div>

                    <div class="card-body">
                        <div class="p-4 border-bottom">
                            <div class="row g-3">
                                <div class="col-md-8 mb-3">
                                    <label class="form-label">Title</label>
                                    <input type="text" name="title" value="{{ $ticket->title }}" class="form-control form-control-lg" required>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Owner</label>
                                    <input type="text" value="{{ Auth::user()->name }}" class="form-control form-control-lg" readonly>
                                    <input type="text" hidden name="owner" value="{{ Auth::user()->id }}">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Customer</label>
                                    <input type="text" name="customer" value="{{ $ticket->customer }}" class="form-control form-control-lg" readonly>
                                    <!-- <select class="form-select" name="customer" id="Customer" aria-label="Customer" required>
                                        @foreach($customers as $customer)
                                            <option value="{{ $customer->email }}"
                                                @if($customer->email == $ticket->email) selected @endif>
                                                {{ $customer->name }} - {{ $customer->email }}
                                            </option>
                                        @endforeach
                                    </select> -->
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Title</label>
                                    <input type="text" name="title" value="{{ old('title', $ticket->title) }}" class="form-control" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="status" id="Status" aria-label="Status" required>
                                        @php
                                            $statuses = ['New', 'Open', 'Unresolved', 'Closed', 'Junk'];
                                        @endphp
                                        @foreach ($statuses as $status)
                                            <option value="{{ $status }}" {{ $ticket->status === $status ? 'selected' : '' }}>
                                                {{ $status }}
                                            </option>
                                        @endforeach            
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Priority</label>
                                    <select class="form-select" name="priority" id="Priority" aria-label="Priority" required>
                                        @php
                                            $priorities = ['Critical', 'High', 'Medium', 'Low'];
                                        @endphp
                                        @foreach ($priorities as $priority)
                                            <option value="{{ $priority }}" {{ $ticket->priority === $priority ? 'selected' : '' }}>
                                                {{ $priority }}
                                            </option>
                                        @endforeach            
                                    </select>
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
                                <button type="submit" name="action" value="Send" class="btn btn-sm btn-success"><i class="bi bi-send me-1"></i>Update</button>
                                <a href="{{ route('ticket.index') }}" class="btn btn-sm btn-danger"><i class="bi bi-x-lg me-1"></i>Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

</x-app-layout>