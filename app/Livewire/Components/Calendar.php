<?php

namespace App\Livewire\Components;

use Livewire\Component;

class Calendar extends Component
{   
    public $input;
  
    public function render()
    {
        return view('components.calendar');
    }
}
