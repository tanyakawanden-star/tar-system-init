<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    public function create(){ return view('auth.login'); }

    public function store(Request $request){
        $request->validate(['email'=>'required|email','password'=>'required']);
        if(Auth::attempt($request->only('email','password'), $request->filled('remember'))){
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }
        return back()->withErrors(['email'=>'Invalid credentials'])->withInput($request->only('email'));
    }

    public function destroy(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
