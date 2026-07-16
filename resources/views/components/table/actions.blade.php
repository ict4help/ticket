<div class="flex items-center justify-center gap-2">

    {{-- View --}}
    <a href="{{ route($route.'.show', $model) }}"
        class="btn btn-primary btn-sm rounded"
        title="View">

        <i class="bi bi-binoculars"></i>

    </a>

    {{-- Edit --}}
    @if(isset($modal))
    <button type="button"
        class="btn btn-success btn-sm rounded"
        title="Edit"
        data-bs-toggle="modal"
        data-bs-target="#{{ $modal }}">
        <i class="bi bi-pencil-square"></i>
    </button>
    @else
    <a href="{{ route($route.'.edit', $model) }}"
        class="btn btn-success btn-sm rounded"
        title="Edit">
        <i class="bi bi-pencil-square"></i>
    </a>
    @endif

    {{-- Delete --}}
    <form action="{{ route($route.'.destroy', $model) }}"
        method="POST"
        class="inline"
        onsubmit="return confirm('Delete this record?')">

        @csrf
        @method('DELETE')

        <button
            type="submit"
            class="btn btn-danger btn-sm rounded"
            title="Delete">

            <i class="bi bi-trash3-fill"></i>

        </button>

    </form>

</div>