<?php

namespace App\Livewire\Booking;

use App\Models\Booking;
use App\Models\room;
use Carbon\Carbon;
use Livewire\Component;

class BookingList extends Component
{   
    public $startDate;
    public $endDate;
    public $rooms;
    public $bookings;
    public $subDay,$addDay;
    public $filteredRooms;
    public $month,$months,$year;
    public $dates;

    public function mount()
    {   
      
        $this->loadRooms();
        $this->months = [
            '01' => 'January',
            '02' => 'February',
            '03' => 'March',
            '04' => 'April',
            '05' => 'May',
            '06' => 'June',
            '07' => 'July',
            '08' => 'August',
            '09' => 'September',
            '10' => 'October',
            '11' => 'November',
            '12' => 'December',
        ];
        $this->month = date('m');
        $this->year = date('Y');
        $this->setDate();
    }

    public function updated($name){
        if($name == 'month' || $name == 'year'){
            $this->setDate();
        }
    }

    public function setDate(){
        $startDate = Carbon::createFromDate($this->year, $this->month, 1); // 1 Juli
        $endDate = Carbon::createFromDate($this->year, $this->month, Carbon::createFromDate($this->year, $this->month, 1)->daysInMonth); // 31 Juli
        $dates = collect();
        for ($date = $startDate; $date <= $endDate; $date->addDay()) {
            $dates->push($date->format('d M Y'));
        }
        $this->dates = $dates;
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
            return $this->rooms->where('id',$id)->first()->sub->count() - $check->booking->count();
        }else{
            return $this->rooms->where('id',$id)->first()->sub->count();
        }
        
    }

    public function cek2($date,$id){
        $filteredRooms = $this->rooms->filter(function ($room) use ($date) {
            return $room->sub->contains(function ($subroom) use ($date) {
                return $subroom->booking->contains(function ($booking) use ($date) {
                    return $booking->checkin->format('Y-m-d') <= $date && $booking->checkout->format('Y-m-d') >= $date || $booking->checkin->format('Y-m-d') == $date;
                });
            });
        });
        $check = $filteredRooms->where('id',$id)->first();
        if( $check){
            return true;
        }else{
            return false;
        }
    }

    public function loadRooms()
    {   
        $this->rooms = room::whereHotelId(auth()->user()->hotel->id)->with('sub')->get();
        $this->bookings = Booking::get();
    }


    public function render()
    {
        return view('booking.booking-list');
    }
}
