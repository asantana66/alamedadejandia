<?php

namespace App\View\Components;

use Closure;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

class UserLogo extends Component
{

    public $capitals;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        if((auth()->user()->hasRole('SuperAdmin'))) {
            $this->capitals = 'SA';
        } else {
            $this->capitals = Str::substr(auth()->user()->name, 0, 1) . Str::substr(auth()->user()->surname, 0, 1);
        }
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.user-logo');
    }
}
