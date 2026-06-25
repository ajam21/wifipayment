<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class TableCard extends Component
{
    public $title;
    public $addUrl;

    public function __construct($title, $addUrl = null)
    {
        $this->title = $title;
        $this->addUrl = $addUrl;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.table-card');
    }
}
