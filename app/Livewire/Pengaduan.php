<?php

namespace App\Livewire;

use Livewire\Component;

class Pengaduan extends Component
{
    public $step = false;
    public $nama, $email, $nomor_hp, $pesan;
    public $rules = [
        'nama' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'nomor_hp' => 'required|string|max:15',
        'pesan' => 'required|string|max:1000',
    ];
    public function kirimPengaduan()
    {
        $this->validate();

        \App\Models\Pengaduan::create([
            'nama' => $this->nama,
            'email' => $this->email,
            'nomor_hp' => $this->nomor_hp,
            'pesan' => $this->pesan,
        ]);

        $this->step = 'complete';
    }
    public function render()
    {
        return view('pengaduan')->layout('components.layouts.skm');
    }
}
