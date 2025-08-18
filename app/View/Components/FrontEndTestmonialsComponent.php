<?php

namespace App\View\Components;

use App\Models\Testmonial;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FrontEndTestmonialsComponent extends Component
{
    /**
     * Create a new component instance.
     */
    public $Testmonials;

    public function __construct()
    {
        //
        // $this->Testmonials = Testmonial::latest()->paginate(6);
        // $this->Testmonials = Testmonial::get();
        $this->Testmonials = Testmonial::all();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.front-end-testmonials-component');
    }
}
