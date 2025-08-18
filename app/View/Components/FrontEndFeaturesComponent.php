<?php

namespace App\View\Components;

use App\Models\Feature;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FrontEndFeaturesComponent extends Component
{
    /**
     * Create a new component instance.
     */

    public $Features;

    public function __construct()
    {
        // 
        $this->Features = Feature::latest()->paginate(6);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.front-end-features-component');
    }
}
