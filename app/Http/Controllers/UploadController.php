<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UploadController extends Controller
{
    function upload(Request $request){

        //$path= $request->file('file')->store('test');
        $path= $request->file('file')->storeAs('public','sahte1.png');
        $fileNameArray= explode('/',$path);
        $fileName= $fileNameArray[1];
        return view('display',['path'=>$fileName]);
    }

}
