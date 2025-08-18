<?php

namespace App\View\Components;

use App\Models\Service;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FrontEndServicesComponent extends Component
{
    /**
     * Create a new component instance.
     */

    public $Services;

    public function __construct()
    {
        //
        $this->Services = Service::latest()->paginate(6);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.front-end-services-component');
    }
}
