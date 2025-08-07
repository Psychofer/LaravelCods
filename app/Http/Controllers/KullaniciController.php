<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Kullanici as ModelsKullanici;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Kullanici;

class KullaniciController extends Controller
{
    function users(){
        $users= DB::select('select * from users');
        return view('users',['users'=>$users]);
    }  //ayrıııı konu

    function queries(){
        
        $response= Kullanici::get();
        $response= Kullanici::all();
        
        $response= Kullanici::where('name','ferhad')->get();
        $response= Kullanici::find(2); //ilk değeri getirir.
        $response=[$response];

        $response= Kullanici::insert([
            'name'=>'ali',
            'email'=>'ali@gmail.com',
            'phone'=>'123456789'
        ]);
        if($response){
            return "Kullanıcı eklendi";
        }else {
            return "Kullanıcı eklenemedi";
        }

        $response= Kullanici::where('name','ali')->update([
            'name'=>'veli',
        ]);
        if($response){
            return "Kullanıcı güncellendi.";
        }else {
            return "Kullanıcı eklenemedi";
        }

        $response= Kullanici::where('name','veli')->delete();
        if($response){
            return "Kullanıcı silindi.";
        }else {
            return "Kullanıcı silinemedi";
        }

        return view('kullanici',['kullanicilar'=>$response]);
    }
}
