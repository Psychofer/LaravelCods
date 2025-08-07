<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    function testFunction(){
        return "Bu bir öğrenci modeli";
    }

    // rotected $table = 'students1';  //tablo ismiyle model ismi aynı olmadığında kullanbılır.

    function getNameAttribute($val){
        return ucfirst($val);
    }

    function getPhoneAttribute($val){
        return "+91-".$val;
    }

    //mudatör kullanımı
    function setNameAttribute($val){
        return $this->attributes['name']=ucfirst($val);
    }

    function setPhoneAttribute($val){
        return $this->attributes['phone']="+90-".$val;
    }
}
