<?php

namespace App\View\Components\Table;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Actions extends Component
{
    public mixed $model;
    public string $route;
    public bool $modal;
    public ?string $showModal = null;
    public ?string $editModal = null;

    public function __construct($model, string $route, bool $modal = false)
    {
        $this->model = $model;
        $this->route = $route;
        $this->modal = $modal;
        
        // We use this in case is modal in the page, then use the modal butoon for view and edit else use the default
        if ($modal) {
            $this->showModal = $route . 'ShowModal';
            $this->editModal = $route . 'EditModal';
        }
    }

    public function render(): View|Closure|string
    {
        return view('components.table.actions');
    }
}