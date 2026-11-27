<?php

namespace App\View\Components\Layout;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Sidebar extends Component
{
    public $mode;
    public $name;
    public $id;
    public $here;
    public $icon;
    public $route;
    public $onclick;
    /**
     * Create a new component instance.
     */
    public function __construct($mode, $name, $id = '', $here = '', $icon = '', $route = '', $onclick = '')
    {
        $this->mode = $mode;
        $this->name = $name;
        $this->id = $id;
        $this->here = $here;
        $this->icon = $icon;
        $this->route = $route;
        $this->onclick = $onclick;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.layout.sidebar');
    }
}
