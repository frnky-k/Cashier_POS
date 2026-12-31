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
        auth()->login();
        return redirect('/'); 
    }
}
