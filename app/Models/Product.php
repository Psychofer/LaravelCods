<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    function Seller(){
        return $this->belongsTo('App\Models\Seller');
        
    }
}
