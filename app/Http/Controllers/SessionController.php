<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    //normal session kısımları
    function login(Request $request){

        $request->session()->put('user',$request->input('user'));
        $request->session()->put('allData',$request->input());

        return redirect('profile');
    }
    function logout(){
        session()->pull('user');
        return redirect('profile');
    }

    // flash session kısımları
    function addUser(Request $request){
        //flash session ile kullanıcı giriş bilgileri saklanır
        $request->session()->flash('message','Kullanıcı kaydedildi');
        $request->session()->flash('name','ferhad');

        //store user data in DB
        return redirect('giris');
    }
}
