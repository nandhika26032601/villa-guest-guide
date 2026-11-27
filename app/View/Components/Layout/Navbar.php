<?php

namespace App\View\Components\Layout;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Navbar extends Component
{
    public $mode;
    public $name;
    public $here;
    public $route;
    public $ukuran;
    /**
     * Create a new component instance.
     */
    public function __construct($mode, $name = '', $here = '', $route = '', $ukuran = '')
    {
        $this->mode = $mode;
        $this->name = $name;
        $this->here = $here;
        $this->route = $route;
        $this->ukuran = $ukuran;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.layout.navbar');
    }
}
