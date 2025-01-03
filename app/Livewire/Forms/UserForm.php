<?php

namespace App\Livewire\Forms;

use App\Models\User;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Livewire\WithFileUploads;

class UserForm extends Form
{   use WithFileUploads;
    #[Rule(['required','string','min:3'])]
    public string $name;
    
    #[Rule(['required','email','min:3','unique:users'])]
    public string $email;

    #[Rule(['required','min:3','confirmed:password_confirmation'])]
    public string $password;

    #[Rule(['required','min:3'])]
    public string $password_confirmation;
    
    #[Rule(['required','string','min:3'])]
    public string $status;
    
    #[Rule(['required','numeric'])]
    public string $nomor_hp;
    
    #[Rule(['string'])]
    public string $foto;

    public $statushotel;

    public function add(){
        $this->validate();
        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
        ]);
        if($this->statushotel){
            $user->givePermissionTo($this->statushotel);
        }
        $user->assignRole($this->status);
        $user->identify()->create([
            'nomor_hp' => $this->nomor_hp,
            'foto' =>  $this->foto
        ]);
        
    }
}
