<div class="row justify-content-center py-2 p-2">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="mb-0 fw-semibold">{{ __('Ticket Details') }}</h5>
                        <small class="text-muted">{{ __('Some ticket data') }}</small>
                    </div>

                    <i class="bi bi-info-circle fs-3 text-success"></i>
                </div>
                <table class="table table-sm table-striped mb-0">
                    <tbody>
                        <tr>
                            <th width="40%">Ticket ID</th>
                            <td>{{ $ticket->id }}</td>
                        </tr>

                        <tr>
                            <th>Ticket Number T#</th>
                            <td>{{ $ticket->ticket_number }}</td>
                        </tr>

                        <tr>
                            <th>Customer</th>
                            <td>{{ $ticket->customer ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Company</th>
                            <td>{{ $ticket->customerName?->company?->name ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Owner</th>
                            <td>{{ $ticket->assignedOwner?->name ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge bg-primary">
                                    {{ $ticket->status }}
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <th>Priority</th>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    {{ $ticket->priority }}
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <th>Created By</th>
                            <td>{{ $ticket->createdBy?->name ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Updated By</th>
                            <td>{{ $ticket->updatedBy?->name ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Created At</th>
                            <td>{{ $ticket->created_at->format('d.m.Y H:i') }}</td>
                        </tr>

                        <tr>
                            <th>Updated At</th>
                            <td>{{ $ticket->updated_at->format('d.m.Y H:i') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>