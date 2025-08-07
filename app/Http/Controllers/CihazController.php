<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cihaz;

class CihazController extends Controller
{
    //
    function index(Cihaz $key){
        return $key;
    }
}
