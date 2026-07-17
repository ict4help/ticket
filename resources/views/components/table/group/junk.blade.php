{{-- Restore Junk --}}
@if($model->status == 'Junk')
    <form action="{{ route('ticket.restore', $model) }}" method="POST" class="d-inline">
        @csrf
        @method('PATCH')

        <button class="btn btn-sm btn-warning" title="Restore">
            <i class="bi bi-arrow-counterclockwise"></i>
        </button>
    </form>
@endif