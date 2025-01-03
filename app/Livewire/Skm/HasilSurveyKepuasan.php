<?php

namespace App\Livewire\Skm;

use App\Models\Skm;
use Carbon\Carbon;
use Livewire\Component;

class HasilSurveyKepuasan extends Component
{      
    public $start_filter,$end_filter,$start,$end;

    public function updated($name){
        if($name == 'start_filter'){
            $this->start = Carbon::parse($this->start_filter)->startOfDay()->toDateTimeString();
        }
        if($name == 'end_filter'){
            $this->end = Carbon::parse($this->end_filter)->endOfDay()->toDateTimeString();
        }
    }

    public function render()
    {   
        $skms = Skm::latest();
       
        
        
        if ($this->start_filter && $this->end_filter) {
            $start_filter = Carbon::parse($this->start_filter)->startOfDay()->toDateTimeString();
            $end_filter = Carbon::parse($this->end_filter)->endOfDay()->toDateTimeString();
            $skms->whereBetween('created_at', [$start_filter, $end_filter]);
        }

        return view('skm.hasil-survey-kepuasan',['skm' => $skms->paginate(150)]);
    }
}
