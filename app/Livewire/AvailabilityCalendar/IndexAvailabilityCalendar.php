<?php

namespace App\Livewire\AvailabilityCalendar;

use App\Models\RateStructure;
use App\Models\room;
use Carbon\Carbon;
use Livewire\Component;

class IndexAvailabilityCalendar extends Component
{   
    public $rooms;
    public $ratestructure;
    public $subDay;
    public $addDay;

    public function mount(){
        $this->rooms = room::whereHotelId(auth()->user()->hotel->id)->with('ratestructure')->latest()->get(); 
        $this->subDay = 5;
        $this->addDay = 5;
    }
    public function prev(){
        $this->subDay += 5;
        $this->addDay -= 5;
    }
    public function next(){
        $this->subDay -= 5;
        $this->addDay += 5;
    }
    
    public function cek($date,$id){
        $filteredRooms = $this->rooms->filter(function ($room) use ($date) {
            return $room->sub->contains(function ($subroom) use ($date) {
                return $subroom->booking->contains(function ($booking) use ($date) {
                    return $booking->checkin->format('Y-m-d') <= $date && $booking->checkout->format('Y-m-d') >= $date || $booking->checkin->format('Y-m-d') == $date;
                });
            });
        });
        $check = $filteredRooms->where('id',$id)->first();
        if( $check){
            return $check->sub->count() - $check->booking->count();
        }else{
            return $this->rooms->where('id',$id)->first()->sub->count();
        }
        
    }
    public function cek2($date,$id){

        $room = $this->rooms->where('id',$id)->first();
        $rate = $room->ratestructure->filter(function ($rate) use ($date) {
            return $rate->on->format('Y-m-d') == $date;
        })->first();
        if($rate){
            return $rate->rate;
        }else{
            return $room->rate;
        }
    }

    public function changeRate($date, $value,$roomId)
    {   
        $date = Carbon::create($date);
        $rt = RateStructure::updateOrCreate(
            ['on' => $date],
            ['room_id' => $roomId,'rate' => $value],
        );
        $this->dispatch('rateChanged',['date'=>$date->format('d M Y'),'newRate'=>$value]);
    }

    public function refresh(){
        $this->render();
    }
    public function render()
    {   
        // sleep(2);
        return view('availability-calendar.index-availability-calendar');
    }
}
