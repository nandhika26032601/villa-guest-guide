<?php

namespace App\View\Components\Layout;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ColSmallBox extends Component
{
    public $icon;
    public $id;
    public $name;
    public $link;
    /**
     * Create a new component instance.
     */
    public function __construct($icon, $id, $name, $link = '')
    {
        $this->icon = $icon;
        $this->id = $id;
        $this->name = $name;
        $this->link = $link;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.layout.col-small-box');
    }
}
