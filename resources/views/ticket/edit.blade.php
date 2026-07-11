<x-app-layout>

    @push('styles')
        @include('partials.stylesheets_ticket')
        @include('partials.stylesheets_suneditor')  
    @endpush

<x-slot:right>
    @include('containers.user_online')
</x-slot:right>

<div class="row justify-content-center py-2 p-2">
    <form enctype="multipart/form-data" method="POST" action="{{ route('ticket.update', $ticket->id) }}" id="ticketForm">
    @csrf
    @method('PUT')
        <div class="bg-white rounded-4 shadow-sm">

            <div class="d-flex justify-content-between align-items-center border-bottom px-4 py-3">
                <div>
                    <h3 class="mb-0">Ticket T#{{ $ticket->ticket_number }} | Edit</h3>
                    <small class="text-muted">Create a new ticket and send the first email.</small>
                </div>

                <div class="btn-group">
                    <button type="submit" name="action" value="Send" class="btn btn-sm btn-success"><i class="bi bi-send me-1"></i>Update</button>
                    <a href="{{ route('ticket.index') }}" class="btn btn-sm btn-danger"><i class="bi bi-x-lg me-1"></i>Cancel</a>
                </div>
            </div>

            <div class="p-4 border-bottom">
                <div class="row g-3">
                    <div class="col-lg-8">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" value="{{ $ticket->title }}" class="form-control form-control-lg" required>
                    </div>

                    <div class="col-lg-4">
                        <label class="form-label">Owner</label>
                        <input type="text" value="{{ Auth::user()->name }}" class="form-control form-control-lg" readonly>
                        <input type="text" hidden name="owner" value="{{ Auth::user()->id }}">
                    </div>

                    <div class="col-lg-6">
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

                    <div class="col-lg-3">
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

                    <div class="col-lg-3">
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
    </form>
</div>

</x-app-layout>