{{-- View --}}
@if(isset($showModal))
    <button
        type="button" class="btn btn-primary btn-sm rounded" title="View" data-bs-toggle="modal" data-bs-target="#{{ $showModal }}">
        <i class="bi bi-binoculars"></i>
    </button>
@else
    <a href="{{ route($route.'.show', $model) }}" class="btn btn-primary btn-sm rounded" title="View">
        <i class="bi bi-binoculars"></i>
    </a>
@endif