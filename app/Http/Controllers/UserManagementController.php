<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UserManagementController extends Controller
{
    public function index(){
        $users = User::with('roles')->paginate(15);
        return view('users.index', compact('users'));
    }

    public function create(){
        $roles = Role::all();
        return view('users.create', compact('roles'));
    }

    public function store(Request $r){
        $r->validate(['name'=>'required','email'=>'required|email','password'=>'required|min:6','roles'=>'required|array']);
        $u = User::create(['name'=>$r->name,'email'=>$r->email,'password'=>bcrypt($r->password)]);
        $u->syncRoles($r->roles);
        return redirect()->route('users.index')->with('success','User created');
    }

    public function edit(User $user){
        $roles = Role::all();
        return view('users.edit', compact('user','roles'));
    }

    public function update(Request $r, User $user){
        $r->validate(['name'=>'required','email'=>'required|email','roles'=>'required|array']);
        $user->update(['name'=>$r->name,'email'=>$r->email]);
        if($r->filled('password')) $user->password = bcrypt($r->password);
        $user->save();
        $user->syncRoles($r->roles);
        return redirect()->route('users.index')->with('success','User updated');
    }

    public function destroy(User $user){
        $user->delete();
        return back()->with('success','User deleted');
    }
}
