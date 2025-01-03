<?php

namespace App\Livewire\Booking;

use App\Models\Booking;
use App\Models\room;
use Carbon\Carbon;
use DateTime;
use Livewire\Attributes\On;
use Livewire\Attributes\Rule;
use Livewire\Component;

class BookingAddIndex extends Component
{   
    #[Rule('required')]
    public $checkin;
    #[Rule('required')]
    public $checkout;

    #[Rule('required')]
    public $package;

    #[Rule('required')]
    public $quantity;

    #[Rule('required')]
    public $first_name;

    #[Rule('required')]
    public $last_name;

    #[Rule('required')]
    public $adult;

    #[Rule('required')]
    public $children;

    #[Rule('required')]
    public $cancellation_policy;

    #[Rule('required')]
    public $email;

    #[Rule('required')]
    public $mobile_number;

    #[Rule('required')]
    public $payment_option;

    #[Rule('required')]
    public $payment_expiry_link;

    #[Rule('required')]
    public $booking_comments;
    
    #[Rule('required')]
    public $internal_comments;

    // #[Rule('required')]
    // public $deposit;

    // #[Rule('required')]
    // public $pay_later;

    #[Rule('required')]
    public $subtotal;

    // #[Rule('required')]
    // public $total;
   
    #[Rule('required')]
    public $room_id;
    
    #[Rule('required')]
    public $subroom_id;

    public $allpackage;
    public $rooms;
    public $room_name;
    public $subroom;
    public $room_number;
    
    #[On('value')]
    public function changevalue($selectedDate2, $input) {
        $date = DateTime::createFromFormat('D M d Y', $selectedDate2);
        $formattedDate = $date->format('Y-m-d');
        $this->{$input} = $formattedDate;
    }
    
    public function mount(){
        $this->allpackage = [
            'Romantic Dinner for Two','Room Breakfast','Breakfast in Bed','Access to Kids Club','Spa Treatments (Massages, Facials)','Access to Fitness Center and Pool'
        ];
        $this->rooms = room::whereHotelId(auth()->user()->hotel->id)->get();
        $this->subroom = [];
    }
    public function updatedRoomId(){
        $room = room::find($this->room_id);
        $this->subroom = $room->sub;
    }
    public function updatedSubtotal(){
        $this->subtotal = 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }
 
    public function save(){
        $this->validateOnly('checkin');
        $checkin = Carbon::parse($this->checkin);
        $this->checkin = $checkin->format('Y-m-d');
        
        $this->validateOnly('checkout');
        $checkout = Carbon::parse($this->checkout);
        $this->checkout = $checkout->format('Y-m-d');

        $data = $this->validate();
        Booking::create($data);
        session()->flash('success','New '.$this->room_name.' - '.$this->room_number.' Booking successfully.');
        return $this->redirect('/bookings',navigate: true);
    }

    public function render()
    {
        return view('booking.booking-add-index');
    }
}
