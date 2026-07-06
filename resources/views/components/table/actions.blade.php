<div class="flex items-center justify-center gap-2">

    {{-- View --}}
    <a href="{{ route($route.'.show', $model) }}"
       class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-sky-600 text-white hover:bg-sky-700 transition"
       title="View">

        <i class="bi bi-binoculars"></i>

    </a>

    {{-- Edit --}}
    <a href="{{ route($route.'.edit', $model) }}"
       class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-green-500 text-white hover:bg-amber-600 transition"
       title="Edit">

        <i class="bi bi-pencil-square"></i>

    </a>

    {{-- Delete --}}
    <form action="{{ route($route.'.destroy', $model) }}"
          method="POST"
          class="inline"
          onsubmit="return confirm('Delete this record?')">

        @csrf
        @method('DELETE')

        <button
            type="submit"
            class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-red-600 text-white hover:bg-red-700 transition"
            title="Delete">

            <i class="bi bi-trash3-fill"></i>

        </button>

    </form>

</div>