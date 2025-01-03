<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Component;
    
class UserDetail extends Component
{   
    public $user;
    public function mount($email){
        $this->user = User::whereEmail($email)->firstOrFail();
    }
    public function render()
    {
        return view('users.user-detail');
    }
}
