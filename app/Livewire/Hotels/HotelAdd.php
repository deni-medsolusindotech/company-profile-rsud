<?php

namespace App\Livewire\Hotels;

use App\Models\Hotel;
use App\Models\User;
use App\Models\UserIdentify;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\Permission\Models\Permission;

class HotelAdd extends Component
{   
    use WithFileUploads;
    public $foto;
    public $name,$logo;
    public $rules = [
        'name' => 'required|string|min:5|unique:hotels',
        'foto' => 'required|image'
    ];
    public function updated($name){
        $this->validateOnly($name);
    }
    public function save(){
        $this->validate();
        $hotel = Hotel::create([
            'name' => $this->name,
            'logo' => $this->foto->store(path: 'logo'),
        ]);
        $role = ['super admin','admin','fo','hotel manager','corp manager'];
        $permission = Permission::create(['name' => $this->name,'guard_name' => 'web']);
        foreach($role as $name_role){
            $user = User::factory()->create([
                'name' =>  $name_role,
                'email' => str($name_role)->replace(' ','').'.'.str(str($this->name)->replace(' ',''))->lower() .'@gmail.com',
                'password' => 'password'
            ]);
            $user->assignRole($name_role);
            $user->givePermissionTo($permission->name);
            UserIdentify::create([
                'user_id' => $user->id,
                'foto' => 'avatar/foto.jpg',
                'nomor_hp' => '6285759200796'
            ]);
        }
        session()->flash('success','Hotel '.$this->name.' add successfully. User super admin, admin, fo, hotel, manager, corp manager, has been create ');
        return $this->redirect('/hotels',navigate: true);
    }
    public function render()
    {
        return view('hotels.hotel-add');
    }
}
