<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class PharmacyLayout extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public mixed $pharmacy = null)
    {
        $this->pharmacy = $pharmacy ?? auth()->guard('pharmacy')->user();
    }

    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('layouts.pharmacy');
    }
}
