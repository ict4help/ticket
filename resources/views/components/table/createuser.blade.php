@if(!\App\Models\User::where('email', $model->customer)->exists())

<form action="{{ route($route.'.createUser', $model) }}" method="POST" class="d-inline">
    @csrf

    <button type="submit"
            class="btn btn-sm btn-warning"
            title="Create User from Customer">
        <i class="bi bi-person-plus"></i>
    </button>
</form>

@endif