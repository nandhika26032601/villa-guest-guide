<?php

namespace App\View\Components\Modal;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CustomModal extends Component
{
    public $name;
    public $ukuran;
    public $action;
    public $method;

    public function __construct($name, $ukuran = 'modal-md', $action = '#', $method = 'POST')
    {
        $this->name = $name;
        $this->ukuran = $ukuran;
        $this->action = $action;
        $this->method = strtoupper($method);
    }
    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.modal.custom-modal');
    }
}
