<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class ProviderLayout extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public mixed $provider = null)
    {
        $this->provider = $provider ?? auth()->guard('provider')->user();
    }

    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('layouts.provider');
    }
}
