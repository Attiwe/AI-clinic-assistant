<?php

namespace App\View\Components;

use App\Models\Doctor;
use Illuminate\View\Component;
use Illuminate\View\View;

class AdminLayout extends Component
{
    public int $pendingCount;

    /**
     * Create a new component instance.
     */
    public function __construct(public ?string $title = null)
    {
        $this->pendingCount = Doctor::pending()->count();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View
    {
        return view('layouts.admin');
    }
}
