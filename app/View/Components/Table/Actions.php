<?php

namespace App\View\Components\Table;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Actions extends Component
{
    public mixed $model;
    public string $route;
    public ?string $modal = null;

    public function __construct($model, string $route, ?string $modal = null)
    {
        $this->model = $model;
        $this->route = $route;
        $this->modal = $modal;
    }

    public function render(): View|Closure|string
    {
        return view('components.table.actions');
    }
}