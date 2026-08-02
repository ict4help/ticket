<?php

namespace App\View\Components\Table;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class UserCreate extends Component
{
    public function __construct(
        public $model,
        public string $route
    ) {
    }

    public function render(): View|Closure|string
    {
        return view('components.table.usercreate');
    }
}