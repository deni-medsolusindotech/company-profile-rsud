<?php

namespace App\Livewire;

use App\Models\Skm;
use Livewire\Component;

class SkmInput extends Component
{   
    public $page = 1;
    public $step = false;
    public $hubungan_dengan_pasien,$usia,$pendidikan,$pekerjaan,$jenis_kelamin,$umur,$u1,$u2,$u3,$u4,$u5,$u6,$u7,$u8,$u9,$nilai_kepuasan,$no_rekam_medik;

    public $page1 = ['no_rekam_medik'];
    public $page2 = ['hubungan_dengan_pasien','usia','pendidikan','pekerjaan','jenis_kelamin','umur'];
    public function selanjutnya(){
        if($this->page == 1){
            $this->validate([
                'no_rekam_medik' => 'required',
            ]);
        }else if($this->page == 2){
            $this->validate([
                'hubungan_dengan_pasien' => 'required','usia' => 'required','pendidikan' => 'required','pekerjaan' => 'required','jenis_kelamin' => 'required',
            ]);
        }

        for($i = 1; $i < 9; $i++){
            $up = $i + 2;
            if($this->page == $up){
                $this->validate([
                    'u'.$i => 'required',
                ]);
            }
        }
        if($this->page == 3){
            $this->validate([
                'u1' => 'required',
            ]);
        }
        $this->page += 1;
    }

    public function save(){
        Skm::create(
            [
               'hubungan_dengan_pasien' => $this->hubungan_dengan_pasien,
               'usia' => $this->usia,
               'pendidikan' => $this->pendidikan,
               'pekerjaan' => $this->pekerjaan,
               'jenis_kelamin' => $this->jenis_kelamin,
               'umur' => $this->umur,
               'u1' => $this->u1,
               'u2' => $this->u2,
               'u3' => $this->u3,
               'u4' => $this->u4,
               'u5' => $this->u5,
               'u6' => $this->u6,
               'u7' => $this->u7,
               'u8' => $this->u8,
               'u9' => $this->u9,
               'nilai_kepuasan' => $this->nilai_kepuasan,
               'no_rekam_medik' => $this->no_rekam_medik,
            ]
            );
            $this->step = 'complete';
    }

    public function render()
    {
        return view('skm-input')->layout('components.layouts.skm');
    }
}
