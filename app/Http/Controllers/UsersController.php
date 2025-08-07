<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UsersController extends Controller
{
    function queries(){
        
        $responese = DB::table('kullanici')->get();
        $responese = DB::table('kullanici')->where('phone','39327919')->get();
        $responese = DB::table('kullanici')->first();
        $responese=[$responese];

        $responese = DB::table('kullanici')->insert([
            'name' => 'johndoe',
            'email' => 'johndoe@example.com',
            'phone' => '39327919'
        ]);

        if($responese){
            echo "Kayıt Başarılı";
        }else{
            echo "Kayıt Başarısız";
        }

        $responese = DB::table('kullanici')->where('name','johndoe')->update([
            'email' => 'coni@example.com',
            'phone' => '8888889999'
        ]);

        if($responese){
            echo "Kayıt güncelllendi";
        }else{
            echo "Kayıt güncelllenmedi";
        }

        $responese = DB::table('kullanici')->where('name','johndoe')->delete();

        if($responese){
            echo "Kayıt silindi";
        }else{
            echo "Kayıt silinmedi";
        }

        return view('kullanici',['kullanicilar'=>$responese]);
    }
}
