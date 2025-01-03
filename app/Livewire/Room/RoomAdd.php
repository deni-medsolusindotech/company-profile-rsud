<?php

namespace App\Livewire\Room;

use App\Models\Hotel;
use App\Models\room;
use App\Models\Subroom;
use Livewire\Attributes\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class RoomAdd extends Component
{   use WithFileUploads;
    
    #[Rule('required|string|min:5|unique:rooms')]
    public $name;
    
    #[Rule('required|string')]
    public $type;
    
    #[Rule('required|numeric')]
    public $number_of_bed;
    
    #[Rule('required|string')]
    public $amenities;
    
    #[Rule('required|numeric')]
    public $max_occupancy;
    
    #[Rule('required|boolean')]
    public $smoking_policy;
    
    #[Rule('required|string')]
    public $accessibility_features;
    
    #[Rule('required|string')]
    public $rate;
    
    #[Rule('required|string')]
    public $description ;

    public $room_count;
    public $room = [];
    public function addRoom(){
        $this->room[] = [
            'name' => '',
            'rate' => $this->rate
        ];
    }
    public function removeRoom($index){
        $this->room = array_filter($this->room, function($value, $key) use ($index) {
            return $key != $index;
        }, ARRAY_FILTER_USE_BOTH);
    
        $this->room = array_values($this->room);
    
    }
    public function mount(){
        $this->addRoom();
    }
    public function updated($name){
        if($name == 'rate'){
           foreach($this->room as $index => $room){
             $this->room[$index]['rate'] = $this->rate; 
           }
        }
    }
    

    public function save(){
        $this->validate([
            'room.*.name' => 'required',
            'room.*.rate' => 'required'
        ]);
        $data = $this->validate();
        $data['rate'] = str_replace(['Rp. ', '.'], '', $this->rate);
        
        $data['hotel_id'] = auth()->user()->hotel->id;
        $room = room::create($data);
        $this->dispatch('saving-foto',modelid: $room->id ,modelname:"room"); 
        foreach($this->room as $r){
            Subroom::create([
                'room_id' => $room->id,
                'name' => $r['name'],
                'rate' => str_replace(['Rp. ', '.'], '', $r['rate']),
            ]);
        }
        session()->flash('success','Room '.$this->name.' add successfully.');
        return $this->redirect('/room',navigate: true);
    }
  

    public function render()
    {   
        return view('room.room-add');
    }
}
