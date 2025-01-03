<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Component;

class Index extends Component
{   public $search,$filter;

    public function toUrl($link){
        return $this->redirect($link,navigate: true);
    }
  
    public function render()
    {   
        $users = User::latest();
        if($this->search){
            $user = $users->where('name','like','%'.$this->search.'%')->with('identify');
        }
        $users = $users->paginate(10);
        return view('users.index',compact('users'));
    }
}
