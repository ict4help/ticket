{{-- Edit --}}
@if(!$model->trashed())
    @if(isset($editModal))
    <button type="button" class="btn btn-success btn-sm rounded" title="Edit" data-bs-toggle="modal" data-bs-target="#{{ $editModal }}">
        <i class="bi bi-pencil-square"></i>
    </button>
    @else
    <a href="{{ route($route.'.edit', $model) }}" class="btn btn-success btn-sm rounded" title="Edit">
        <i class="bi bi-pencil-square"></i>
    </a>
    @endif
@endif