<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
class AuthController {
 public function form(){ return view('login'); }
 public function login(Request $r){
  $r->validate(['email'=>'required|email','password'=>'required']);
  $u=DB::table('users')->where('email',$r->email)->first();
  if(!$u || !Hash::check($r->password,$u->password)) return back()->withErrors(['email'=>'Incorrect email or password.'])->withInput();
  $r->session()->regenerate(); session(['user_id'=>$u->id,'user_name'=>$u->name,'user_role'=>$u->role]);
  return redirect('/');
 }
 public function logout(Request $r){ $r->session()->invalidate(); $r->session()->regenerateToken(); return redirect('/login'); }
}
