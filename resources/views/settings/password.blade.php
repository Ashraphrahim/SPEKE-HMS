@extends('layout')
@section('content')
<h1>Administrator settings</h1>
<p class="muted">Manage your SPEKE HMS sign-in security.</p>
<div class="card" style="max-width:620px;margin-top:22px">
 <h2>Change password</h2>
 <p class="muted">Choose a strong password with at least 10 characters. Your current password is required to make this change.</p>
 @if(session('success'))<div class="alert">{{session('success')}}</div>@endif
 @if($errors->any())<div class="alert error">@foreach($errors->all() as $error)<div>{{$error}}</div>@endforeach</div>@endif
 <form method="post" action="/settings/password">
  @csrf
  <label for="current_password">Current password</label>
  <input id="current_password" type="password" name="current_password" autocomplete="current-password" required>
  <label for="password">New password</label>
  <input id="password" type="password" name="password" autocomplete="new-password" minlength="10" required>
  <label for="password_confirmation">Confirm new password</label>
  <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" minlength="10" required>
  <button type="submit">Update password</button>
 </form>
</div>
@endsection
