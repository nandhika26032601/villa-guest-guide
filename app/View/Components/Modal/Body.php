<?php

namespace App\View\Components\Modal;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Body extends Component
{
    public $tipe;
    public $label;
    public $id;
    public $name;
    public $upper;
    public $min;
    public $max;
    public $accept;
    public $readonly;
    public $disable;
    public $multiple;
    public $defaultOption;
    public $row;
    public $modal;
    public $placeholder;
    public $formclass;
    public $class;
    public $tooltip;
    public $value;
    public $onclick;
    public $validation; // untuk isi alert form validation
    public $required;

    /**
     * Create a new component instance.
     */
    public function __construct($tipe, $label, $id, $name = null, $upper = true, $min = 1, $max = 999999999999, $accept = "*", $readonly = '', $disable = '', $multiple = '', $defaultOption = true, $row = 2, $modal = '', $placeholder = '', $class = '', $formclass = '', $tooltip = '', $value = '', $onclick = '', $validation = '', $required = '')
    {
        $this->tipe = $tipe;
        $this->label = $label;
        $this->id = $id;
        $this->name = $name ? $name : $id;
        $this->upper = $upper;
        $this->min = $min;
        $this->max = $max;
        $this->accept = $accept;
        $this->readonly = $readonly;
        $this->disable = $disable;
        $this->multiple = $multiple;
        $this->defaultOption = $defaultOption;
        $this->row = $row;
        $this->modal = $modal;
        $this->placeholder = $placeholder;
        $this->class = $class;
        $this->formclass = $formclass;
        $this->tooltip = $tooltip;
        $this->value = $value;
        $this->onclick = $onclick;
        $this->validation = $validation;
        $this->required = $required;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.modal.body');
    }
}
