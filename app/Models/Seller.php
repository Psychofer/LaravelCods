<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seller extends Model
{
    //

    function ProductData(){
        return $this->hasOne('App\Models\Product');
        //eğer ki diğer tablunun adı saller_id değilse owen_id gibi bir şeyse hata verir bunu önlemek için: return $this->hasOne('App\Models\Product',"owen_id"); diye yazılmalı...
    }

    function ProductMany(){
        return $this->hasMany('App\Models\Product');
    }
}
