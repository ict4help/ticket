<!-- We use props for small button Delete in navigations menu -->
@props([
    'model',
    'route',
    'compact' => false,
])

@if(($model->status ?? null) !== 'Junk' || !$model->trashed())
<form action="{{ route($route.'.destroy', $model) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this record?')">
    @csrf
    @method('DELETE')

    <button type="submit" class="{{ $compact ? 'btn btn-link text-danger p-0 ms-2' : 'btn btn-danger btn-sm rounded' }}" title="Delete">
        <i class="bi bi-trash3-fill"></i>
    </button>
</form>
@endif