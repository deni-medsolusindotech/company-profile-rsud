<?php

namespace App\Livewire\Profile;

use Livewire\Component;

class ProfileIndex extends Component
{   public $page = 'user';
    public $queryString = ['page' => ['except' => 'user']];
    public function render()
    {
        return view('profile.profile-index');
    }
}
