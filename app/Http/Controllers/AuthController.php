<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //Registering the user
    public function register(Request $request){
        //User validation
        $fields = $request->validate([
            'username'=>['required','string','max:255'],
            'email'=>['required','email','max:255','unique:users'],
            'password'=>['required','min:3','confirmed'],
            ]);

        //registering new user
            $user = User::create($fields);
        //Login user
        Auth::login($user); 
        //redirecting to the store front   
        return redirect()->route('store');

    }

    public function login(Request $request){
        //User validation
        $fields = $request->validate([
            
            'email'=>['required','email','max:255'],
            'password'=>['required'],
            ]);
        //Attempting to login the user
        if(Auth::attempt($fields, $request->remember)){
            //redirecting to the page where user left from
            return redirect()->intended(''); 
        }  else{
            return back()->withErrors(['failed'=> 'Credentials did not match the records']);
        }
        
}
}