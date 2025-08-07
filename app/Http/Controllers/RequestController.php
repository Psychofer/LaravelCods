<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    function login(Request $istek){
        echo $istek->method();
        echo "<br>";
        echo $istek->path();
        echo "<br>";
        echo $istek->input('password');
        echo "<br>";
        print_r($istek->input());
        echo "<br>";
        print_r($istek->collect());
        echo "<br>";
        echo $istek->ip();
        echo "<br>";

        if($istek->method('POST')){
            echo "bu bir post kodu";
        }else{
            echo "bu bir başka istek kodu";
        }

        echo"<br>";
        if($istek->is('request')){
            echo "bu request url isteği";
        }else{
            echo "bu bir başka istek kodu";
        }
    }
}
