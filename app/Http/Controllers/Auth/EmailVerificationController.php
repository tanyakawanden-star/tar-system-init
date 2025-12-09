<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\URL;
use App\Models\User;

class EmailVerificationController extends Controller
{
    public function notice(){ return view('auth.verify.notice'); }

    public function verify(Request $request, $id, $hash){
        $user = User::findOrFail($id);
        if(! URL::hasValidSignature($request)) {
            abort(403);
        }
        if($user->hasVerifiedEmail()) return redirect()->route('dashboard');
        $user->markEmailAsVerified();
        event(new Verified($user));
        return redirect()->route('dashboard')->with('success','Email verified');
    }

    public function resend(Request $request){
        $request->user()->sendEmailVerificationNotification();
        return back()->with('success','Verification link sent');
    }
}
