@extends('layout')
@section('content')
<div class="card" style="max-width:420px;margin:8vh auto">
 <h1>Sign in to SPEKE</h1>
 <p class="muted">Hotel management portal</p>
 @if($errors->any())<div class="alert error">{{$errors->first()}}</div>@endif
 <form method="post" action="/login">
  @csrf
  <label>Email</label>
  <input type="email" name="email" value="{{old('email')}}" required autocomplete="username">
  <label>Password</label>
  <div style="position:relative;margin:6px 0 14px">
   <input id="admin-password" type="password" name="password" required autocomplete="current-password" style="margin:0;padding-right:48px">
   <button type="button" id="toggle-admin-password" aria-label="Show password" aria-pressed="false" title="Show password" style="position:absolute;right:5px;top:50%;transform:translateY(-50%);background:transparent;color:#526277;padding:7px;border:0;display:grid;place-items:center">
    <svg id="password-eye" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
   </button>
  </div>
  <button style="width:100%">Sign in</button>
 </form>
</div>
<script>
(function(){
 const field=document.getElementById('admin-password');
 const toggle=document.getElementById('toggle-admin-password');
 const eye=document.getElementById('password-eye');
 if(!field||!toggle||!eye)return;
 toggle.addEventListener('click',function(){
  const show=field.type==='password';
  field.type=show?'text':'password';
  toggle.setAttribute('aria-pressed',String(show));
  toggle.setAttribute('aria-label',show?'Hide password':'Show password');
  toggle.title=show?'Hide password':'Show password';
  eye.innerHTML=show
   ? '<path d="M3 3l18 18"/><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a16.5 16.5 0 0 1-3.1 3.8"/><path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1 0 1.9-.2 2.7-.5"/>'
   : '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>';
 });
})();
</script>
@endsection