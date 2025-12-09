<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisteredUserController extends Controller
{
    public function create(){ return view('auth.register'); }

    public function store(Request $request){
        $request->validate([ 'name'=>'required|string|max:255', 'email'=>'required|string|email|max:255|unique:users', 'password'=>'required|string|min:6|confirmed' ]);

        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
        ]);

        // assign default role
        if(class_exists('\Spatie\Permission\Models\Role')){
            $user->assignRole('employee');
        }

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
