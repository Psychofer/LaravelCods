<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OgrenciController extends Controller
{
    function show(){
        return "show öğrenci listesi";
    }
    function add(){
        return "add öğrenci";
    
        }
    function delete(){
        return "silme öğrenci";
    }
    function about($name){
        return $name;
    }

}
