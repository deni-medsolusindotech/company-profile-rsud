<?php

namespace App\Livewire\Room;

use App\Models\Hotel;
use App\Models\room;
use Livewire\Component;

class RoomIndex extends Component
{   
    public $search,$filter;
    public function toUrl($link){
        return $this->redirect($link,navigate: true);
    }
    public function render()
    {   
        $rooms = room::whereHotelId(auth()->user()->hotel->id)->with('sub')->latest();
        if($this->search){
            $rooms = $rooms->where('name','like','%'.$this->search.'%')
                            ->orWhere('type','like','%'.$this->search.'%')
                            ->orWhere('max_occupancy','like','%'.$this->search.'%')
                            ->orWhere('number_of_bed','like','%'.$this->search.'%')
                            ->orWhere('amenities','like','%'.$this->search.'%')
                            ->orWhere('rate','like','%'.$this->search.'%');
        }
        $rooms = $rooms->paginate(5);
        return view('room.room-index',compact('rooms'));
    }
}
