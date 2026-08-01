<div class="flex items-center justify-center gap-2">

    <x-table.group.show 
        :model="$model" 
        :route="$route"
        :showModal="$showModal"  />

    @if(auth()->user()->isAdmin() || auth()->user()->isAdmin())
    <x-table.group.edit
        :model="$model"
        :route="$route"
        :editModal="$editModal" />
    @endif

    <x-table.group.delete
        :model="$model"
        :route="$route" />

    <x-table.group.restore
        :model="$model"
        :route="$route" />

</div>