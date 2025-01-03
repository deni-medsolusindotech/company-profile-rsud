<?php

namespace App\Livewire\Profile;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class ProfilePassword extends Component
{   public $lama,$baru,$confirmation;
    protected $rules = [
        'lama' => 'required|min:6',
        'confirmation' => 'required|min:6',
        'baru' => 'required|min:6',
    ];
    public function save(){
    $this->validate();
    $password = Hash::check($this->lama,auth()->user()->password);
    if($this->baru != $this->confirmation){
        throw ValidationException::withMessages(['confirmation' => ['password konfirmasi tidak sama.'],]);
    }
    if(!$password){
        throw ValidationException::withMessages(['lama' => ['password anda salah.'],]);
    }
    
    if($this->baru == $this->confirmation && $password){

        session()->flash('success','Password berhasil di edit');
        User::whereId(auth()->user()->id)->update([
            'password' => Hash::make($this->baru),
        ]);
        //    log::create([
            //         'user_id' => auth()->user()->id,
            //         'table'   => 'users',
            //         'keterangan'=> 'Edit Password'
            //     ]);
            return $this->redirect(route('login'),navigate:true);
        }
}
    public function render()
    {
        return view('profile.profile-password');
    }
}
