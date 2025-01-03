<?php

namespace App\Livewire\Profile;

use App\Models\User;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProfileUser extends Component
{   
    use WithFileUploads;
    public $foto;
    public $user,$newfoto,$old_user;
    public $rules = [
        'user.name' => 'required|string|min:3',
        'user.email' => 'required|email|min:3',
    ];
    public function mount(){
        $user = auth()->user();
        $this->old_user = $user;
        $this->user = collect($user)->toArray();
    }
    public function save(){
        $this->validate();
        $user = User::find(auth()->user()->id);
        $user->update([
            'name' => $this->user['name'],
            'email' => $this->user['email'],
        ]);
        session()->flash('success','Data profile berhasil di update');
        return $this->redirect(route('profile'),navigate: true);
    }
    public function render()
    {
        return view('profile.profile-user');
    }
}
