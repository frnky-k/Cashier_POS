<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function register(Request $request){
        $registerFields = $request->validate([
            'name'=>['required', 'min:3', 'max:50', Rule::unique('users', 'name')],
            'email'=>['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password'=>['required', 'min:8'],
        ]);

        $registerFields['password']= bcrypt($registerFields['password']);
        $user = User::create($registerFields);
        auth()->login($user);
        return redirect('/'); 
    }

    public function login(Request $request){
        $loginFields = $request->validate([
            'name'=>['required', 'min:3', 'max:50'],
            'password'=>['required'],
        ]);

        if(auth()->attempt(['name'=>$loginFields['name'], 'password'=>$loginFields['password']])){
            $request->session()->regenerate();
            return redirect('/');
        }
    }

    public function logout(Request $request){
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        auth()->logout();
        return redirect('/');
    }
}
