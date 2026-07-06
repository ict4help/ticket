<?php

namespace App\View\Components\Table;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Actions extends Component
{
    public mixed $model;
    public string $route;

    public function __construct($model, string $route)
    {
        $this->model = $model;
        $this->route = $route;
    }

    public function render(): View|Closure|string
    {
        return view('components.table.actions');
    }
}