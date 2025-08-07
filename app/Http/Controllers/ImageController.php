<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Image;

class ImageController extends Controller
{
    //
    function upload(Request $request){

        $path= $request->file('file')->store('public');
        $pathArray=explode('/',$path);
        $imgPath= $pathArray[1];
        $image= new Image();
        $image->path=$imgPath;
        if( $image->save()){
            return redirect('list');
        }
    }

    function list(){

        $imageData= image::all();
        return view('displayy',['imageData'=>$imageData]);
    }
}

