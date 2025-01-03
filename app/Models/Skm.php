<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skm extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function getHasilAttribute(){
       $data =  $this->u1 +$this->u2 +$this->u3 +$this->u4 +$this->u5 +$this->u6 +$this->u7 +$this->u8 +$this->u9 ;
       $data = $data / 9;
       $data = round($data, 2);
       return $data;
    }
}
