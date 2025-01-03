<?php

namespace App\Livewire\Users;

use App\Livewire\Forms\UserForm;
use App\Models\Hotel;
use App\Models\User;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\Permission\Models\Role;

class Tambah extends Component
{   use WithFileUploads;
    public UserForm $user;
    public $foto, $roles,$hotels;
    protected $rules = [
        'foto' => "required|mimes:png,jpg,jpeg"
    ];
    public function updated($name){
        if($name == 'foto'){
            $this->validateOnly($name);
        }
    }
    public function mount(){
        $this->roles = Role::pluck('name');
        $this->hotels = Hotel::all()->pluck('name');
        $this->user->status = false;
    }
    public function save(){
        if($this->user->status != 'najjo admin' && $this->user->status != null){
            $this->validate([
                'user.statushotel' => 'required'
            ]);
        }else{
            $this->user->statushotel = null;
        }
        $this->validateOnly('foto');
        $this->user->foto = $this->foto->store(path: 'avatar');
        $this->user->add();
        session()->flash('success','user '.$this->user->name.' berhasil ditambahkan.');
        return $this->redirect('/users',navigate: true);
    }
    public function render()
    {
        return view('users.tambah');
    }
}