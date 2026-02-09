<?php

namespace App\Http\Controllers\AuthController;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class RegisterController extends Controller
{
    //

    public function register(Request $request){
        // dd($request->all());
        $data = $request->validate([
            "name"=> "required|string|max:255",
            "email"=> "required|unique:users|email",
            "password"=> "required|string|min:8|max:12",
         ]);


         User::create($data);

         return view('User.login');

           
    }
}
