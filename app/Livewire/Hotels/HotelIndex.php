<?php

namespace App\Livewire\Hotels;

use App\Models\Hotel;
use Livewire\Component;

class HotelIndex extends Component
{   
    public $search,$filter;
    
    public function render()
    {    
        $hotels = Hotel::latest();
        if($this->search){
            $hotels = $hotels->where('name','like','%'.$this->search.'%');
        }
        $hotels = $hotels->paginate(5);
        return view('hotels.hotel-index',compact('hotels'));
    }
}
