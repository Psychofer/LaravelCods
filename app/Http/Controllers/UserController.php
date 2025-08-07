<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Http;

class UserController extends Controller
{
    // function getUser(){
        
    //    //return "this is jaxfel stdio";
    //     return view('user');
    // }

    function aboutUser($name){

        //return " merhaba this is ".$name;
        return view('about',['name' => $name]);
    }

    function adminLogin(){
        //return " merhaba this is ".$name;
        return view('admin.login');
    }

    function userHome(){
        $name="anil";
        $users=['anil', 'sam', 'peter'];
        return view('home',['name' => $name, 'users' => $users]);  
    }

    function userAbout(){
        //return " merhaba this is ".$name;
        return view('about');  
    }

    function adminnLogin(){
        if(View::exists('admin.login')){
            return view('admin.login');
        }else{
            return "admin.login view yok";
        }
    }
    // function addUser(Request $request){

    //     echo $request->username;
    //     echo "<br/>";
    //     echo $request->city;
    //     echo "<br/>";
    //     echo $request->email;
    // }

    function addUser(Request $request){

        $request->validate([
            'username' =>'required|min:3 | max:10',
            'city' =>'required | Uppercase',
            'email' =>'required | email',
        ],
        [

            'username.required' => 'Kullanıcı adı boş bırakılamaz.',
            'username.min' => 'Kullanıcı adı en az 3 karakter olmalıdır.',
            'username.max' => 'Kullanıcı adı en fazla 10 karakter olmalıdır.',
            'city.required' => 'şehir boş bırakılamaz.',
            'city.uppercase' => 'şehirlerin büyük harfle yazılması gerekiyor.',
            'email.required' => 'E-posta boş bırakılamaz.',
            'email.email' => 'Lütfen geçerli bir e-posta adresi giriniz.',
        ]);
        return $request;
        
    }

    function getUser(){

        $response = Http::get('https://jsonplaceholder.typicode.com/users/1');
        $response=$response->body();
        return view('user',['data'=>json_decode($response)]);
    }
}
