<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // function show(){
    //     // return redirect()->to('home/profile/user');
    //     return to_route('hm');
    // }
    // function user(){

    //     return to_route('user',['name'=>'jaxfel']);
    // }
    function show(){
        return "show öğrenci listesi";
    }

    function add(){
        return "add öğrenci sayfası";
    }
}
