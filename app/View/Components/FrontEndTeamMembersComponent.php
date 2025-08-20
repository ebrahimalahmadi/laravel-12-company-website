<?php

namespace App\View\Components;

use App\Models\Member;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FrontEndTeamMembersComponent extends Component
{
    /**
     * Create a new component instance.
     */
    public $TeamMembers;

    public function __construct()
    {
        //
        $this->TeamMembers = Member::latest()->paginate(4);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.front-end-team-members-component');
    }
}
