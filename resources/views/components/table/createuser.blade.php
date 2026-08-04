@if(!$model->customerName)
    <form action="{{ route('ticket.createCustomer', $model) }}"
          method="POST"
          class="d-inline"
          onsubmit="return confirm('Create a user account and send a welcome email?')">
        @csrf

        <button
            type="submit"
            class="btn btn-sm btn-warning"
            title="Create Customer">
            <i class="bi bi-person-plus"></i>
        </button>
    </form>
@else
    <span class="badge bg-success" title="Customer already has an account">
        <i class="bi bi-person-check"></i>
    </span>
@endif