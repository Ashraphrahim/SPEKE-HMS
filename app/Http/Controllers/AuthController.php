<?php
namespace App\\Http\\Controllers;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Support\\Facades\\Hash;
class AuthController {
 public function form(){ return view('login'); }
 public function login(Request $r){
  $r->validate(['email'=>'required|email','password'=>'required']);
  $u=DB::table('users')->where('email',$r->email)->first();
  if(!$u || !Hash::check($r->password,$u->password)) return back()->withErrors(['email'=>'Incorrect email or password.'])->withInput();
  $r->session()->regenerate(); session(['user_id'=>$u->id,'user_name'=>$u->name,'user_role'=>$u->role]);
  return redirect('/');
 }
 public function passwordForm(){ return view('settings.password'); }
 public function changePassword(Request $r){
  $r->validate([
   'current_password'=>'required|string',
   'password'=>'required|string|min:10|confirmed',
  ],[
   'password.min'=>'Your new password must be at least 10 characters.',
   'password.confirmed'=>'The new password confirmation does not match.',
  ]);
  $user=DB::table('users')->where('id',session('user_id'))->first();
  if(!$user || !Hash::check($r->current_password,$user->password)){
   return back()->withErrors(['current_password'=>'Your current password is incorrect.']);
  }
  DB::table('users')->where('id',$user->id)->update([
   'password'=>Hash::make($r->password),
   'updated_at'=>now(),
  ]);
  $r->session()->regenerate();
  return back()->with('success','Your password has been changed successfully.');
 }
 public function logout(Request $r){ $r->session()->invalidate(); $r->session()->regenerateToken(); return redirect('/login'); }
}
