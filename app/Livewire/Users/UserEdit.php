<?php

namespace App\Livewire\Users;

use App\Livewire\Forms\UserForm;
use App\Models\Hotel;
use App\Models\User;
use Livewire\Attributes\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\Permission\Models\Role;

class UserEdit extends Component
{   use WithFileUploads;
    public $user;
    public $foto, $roles,$hotels;
    protected $rules = [
        'foto' => "required|mimes:png,jpg,jpeg"
    ];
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
    public function updated($name){
        if($name == 'foto'){
            $this->validateOnly($name);
        }
    }
    public function mount($email){
        $this->roles = Role::pluck('name');
        $this->hotels = Hotel::all()->pluck('name');
        $this->user = User::whereEmail($email)->firstOrfail();
        $this->name= $this->user->name;
        $this->email= $this->user->email;
        $this->password= $this->user->password;
        $this->nomor_hp= $this->user->nomor_hp;
        $this->foto=  $this->user->fot;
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
        return view('users.user-edit');
    }
}
