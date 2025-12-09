<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PasswordResetController extends Controller
{
    public function request(){ return view('auth.passwords.email'); }

    public function sendResetLinkEmail(Request $request){
        $request->validate(['email'=>'required|email']);
        $status = Password::sendResetLink($request->only('email'));
        if($status == Password::RESET_LINK_SENT){
            return back()->with('status', __($status));
        }
        return back()->withErrors(['email'=>__($status)]);
    }

    public function showResetForm(Request $request, $token = null){
        return view('auth.passwords.reset')->with(['token'=>$token,'email'=>$request->email]);
    }

    public function reset(Request $request){
        $request->validate(['token'=>'required','email'=>'required|email','password'=>'required|confirmed|min:6']);
        $status = Password::reset($request->only('email','password','password_confirmation','token'), function($user, $password){
            $user->forceFill(['password'=>Hash::make($password)])->save();
            Auth::login($user);
        });
        if($status == Password::PASSWORD_RESET){
            return redirect()->route('dashboard')->with('success','Password reset successful');
        }
        return back()->withErrors(['email'=>[__($status)]]);
    }
}
