<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserauthController extends Controller
{
    //
    function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return ['result' => "Kullanıcı adı veya şifre hatalı",'success' => false];
        }
        $success['token']=$user->createToken('MyApp')->plainTextToken;
        $success['name']=$user->name;
        return ['result' => $success, 'msg' => "kullanıcı başarıyla kaydoldu"];
    }

    function signup(Request $request)
    {
        $input = $request->all();
        $input['password'] = bcrypt($input['password']);
        $user = User::create($input);
        $success['token']=$user->createToken('MyApp')->plainTextToken;
        $success['name']=$user->name;
        return ['result' => $success, 'msg' => "kullanıcı başarıyla kaydoldu"];
    }
}
