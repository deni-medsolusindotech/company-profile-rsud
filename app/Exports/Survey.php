<?php

namespace App\Exports;

use App\Models\Skm;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class Survey implements FromView
{   public $start,$end;
    public function __construct($start,$end){
        $this->start = $start;
        $this->end = $end;
    }
    public function view(): View
    {     
        $data = Skm::latest()->whereBetween('created_at', [$this->start, $this->end]);
        return view('exports.survey', [
            'skm' => $data->get(),
            'start' => $this->start,
            'end' => $this->end
        ]);
    }
}