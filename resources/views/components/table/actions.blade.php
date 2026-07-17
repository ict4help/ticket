<div class="flex items-center justify-center gap-2">

    <x-table.group.view 
        :model="$model" 
        :route="$route" />

    <x-table.group.edit
        :model="$model"
        :route="$route"
        :modal="$modal ?? null" />

    <x-table.group.delete
        :model="$model"
        :route="$route" />

    <x-table.group.junk
        :model="$model"
        :route="$route" />

</div>