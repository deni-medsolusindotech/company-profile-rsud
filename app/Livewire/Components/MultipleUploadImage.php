<?php

namespace App\Livewire\Components;

use App\Models\photo;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class MultipleUploadImage extends Component
{   use WithFileUploads;

    public $foto = [];
    public $fotos = [];
    public function updatedFoto()
    {
        $this->validate([
            'foto.*' => 'image|max:1024', // Contoh validasi untuk file gambar maksimum 1MB
        ]);
        $this->fotos[] = $this->foto[0];
        $this->foto = null;
    }

    public function addPhoto()
    {
        $this->fotos[] = null; // Menambahkan elemen baru ke array
    }

    public function removePhoto($index)
    {
        unset($this->fotos[$index]);
        $this->fotos = array_values($this->fotos); // Mengatur ulang kembali array untuk menghindari indeks yang hilang
    }

    #[On('saving-foto')]
    public function save($modelid,$modelname)
    {   
        foreach ($this->fotos as $photo) {
            photo::create([
                'name' => $photo->store(path:'room'),
                'model_id' => $modelid,
                'model' => $modelname
            ]); 
        }
        $this->dispatch('photosUploaded');
    }

    public function render()
    {
        return view('components.multiple-upload-image');
    }
}
