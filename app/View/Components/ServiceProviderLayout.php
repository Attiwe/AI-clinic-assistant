<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class ServiceProviderLayout extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public mixed $serviceProvider = null)
    {
        $this->serviceProvider = $serviceProvider ?? auth()->guard('service_provider')->user();
    }

    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('layouts.service_provider');
    }
}
