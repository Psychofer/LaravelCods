<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    function get(){
        return "Route get methodu";
    }
    function post(){
        return "Route post methodu";
    }
    function put(){
        return "Route put methodu";
    }
    function delete(){
        return "Route delete methodu";
    }
    function any(){
        return "herhangi bir method";
    }
    function group1(){
        return "gropu1 bir method";
    }
    function group2(){
        return "group2 bir method";
    }

}
