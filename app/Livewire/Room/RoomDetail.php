<?php

namespace App\Livewire\Room;

use App\Models\Booking;
use App\Models\room;
use App\Models\Subroom;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class RoomDetail extends Component
{   
    public $room,$name;

    public function mount($name){
        $this->room = room::whereName($name)->first();
        $this->name = $name;
    }
    public function delete($password){
        if (Hash::check($password, auth()->user()->password)) {
            Subroom::whereRoomId($this->room->id)->delete();
            Booking::whereRoomId($this->room->id)->delete();
            $this->room->delete();
            $this->redirect('/room',navigate:true);
            session()->flash('success','Room '.$this->name.' Deleted successfully.');

        }else{
            $this->dispatch('passwordsalah');
        }
    }
    public function render()
    {
        return view('room.room-detail');
    }
}
