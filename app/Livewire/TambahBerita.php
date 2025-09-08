<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;

class TambahBerita extends Component
{
    use WithFileUploads;

    public $step = false;
    public $judul, $gambar, $isi;
    public $rules = [
        'judul' => 'required|string|max:255',
        'gambar' => 'required|file|max:2048', // maksimal 2MB
        'isi' => 'required|string|max:1000',
    ];
    public function tambah()
    {
        $this->validate();
        $path = $this->file->store('uploads', 'public'); // simpan di storage/app/public/uploads

        \App\Models\Portalberita::create([
            'judul' => $this->judul,
            'gambar' => $path,
            'isi' => $this->isi,
        ]);

        $this->step = 'complete';
    }

    public function render()
    {
        return view('tambah-berita');
    }
}
