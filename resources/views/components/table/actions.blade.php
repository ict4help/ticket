<div class="flex items-center justify-center gap-2">

    <x-table.group.view 
        :model="$model" 
        :route="$route"
        :showModal="$showModal"  />

    <x-table.group.edit
        :model="$model"
        :route="$route"
        :editModal="$editModal" />

    <x-table.group.delete
        :model="$model"
        :route="$route" />

    <x-table.group.junk
        :model="$model"
        :route="$route" />

</div>