{{-- Restore --}}
@if($model->status == 'Junk')
    <form action="{{ route($route.'.restore', $model) }}" method="POST" class="d-inline">
        @csrf
        @method('PATCH')

        <button class="btn btn-sm btn-warning" title="Restore">
            <i class="bi bi-arrow-counterclockwise"></i>
        </button>
    </form>
@elseif($model->status == 'Inactive')
    <form action="{{ route($route.'.restore', $model) }}" method="POST" class="d-inline">
        @csrf
        @method('PATCH')

        <button class="btn btn-sm btn-warning" title="Restore">
            <i class="bi bi-arrow-counterclockwise"></i>
        </button>
    </form>
@endif