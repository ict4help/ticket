{{-- Restore --}}
@if($model->trashed() && $model->id != 2)
    <form action="{{ route($route.'.restore', $model) }}" method="POST" class="d-inline" onsubmit="return confirm('Restore this record?')">
        @csrf
        @method('PATCH')

        <button class="btn btn-sm btn-warning" title="Restore">
            <i class="bi bi-arrow-counterclockwise"></i>
        </button>
    </form>
@endif

<!-- @if($model->status == 'Junk' && auth()->id() != 2)
    <form action="{{ route($route.'.restore', $model) }}" method="POST" class="d-inline">
        @csrf
        @method('PATCH')

        <button class="btn btn-sm btn-warning" title="Restore">
            <i class="bi bi-arrow-counterclockwise"></i>
        </button>
    </form>
@elseif($model->status == 'Inactive' && auth()->id() != 2)
    <form action="{{ route($route.'.restore', $model) }}" method="POST" class="d-inline">
        @csrf
        @method('PATCH')

        <button class="btn btn-sm btn-warning" title="Restore">
            <i class="bi bi-arrow-counterclockwise"></i>
        </button>
    </form>
@endif -->