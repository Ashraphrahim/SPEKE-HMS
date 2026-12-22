@extends('public.layout')
@section('title','Reserve a Room | SPEKE HOTEL')
@section('content')
<section class="section soft"><div class="container" style="max-width:850px"><div class="eyebrow" style="color:#a77d3f">Online reservation</div><h2>Choose your room</h2><p class="lead">Available rooms for {{ $checkIn }} to {{ $checkOut }}. Your request will be sent to the hotel for confirmation.</p>
@if($errors->any())<div class="error-list">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
@if($rooms->isEmpty())<div class="empty">No rooms are available for these dates. Please <a href="/stay#reserve" style="color:#1769aa;text-decoration:underline">choose different dates</a>.</div>@else
<form class="booking-panel" method="post" action="{{ route('public.booking.store') }}">@csrf
<div class="fields"><div><label>CHECK-IN</label><input type="date" name="check_in" value="{{ old('check_in',$checkIn) }}" min="{{ date('Y-m-d') }}" required></div><div><label>CHECK-OUT</label><input type="date" name="check_out" value="{{ old('check_out',$checkOut) }}" required></div></div>
<label>AVAILABLE ROOM</label><select name="room_id" required><option value="">Select a room</option>@foreach($rooms as $room)<option value="{{ $room->id }}" @selected(old('room_id',$selectedRoom)==$room->id)>{{ $room->room_type }} — Room {{ $room->room_number }} — UGX {{ number_format($room->rate) }} per night</option>@endforeach</select>
<div class="fields"><div><label>FULL NAME</label><input name="guest_name" value="{{ old('guest_name') }}" maxlength="160" required placeholder="Your full name"></div><div><label>PHONE NUMBER</label><input name="phone" value="{{ old('phone') }}" maxlength="40" required placeholder="+256..."></div><div><label>EMAIL ADDRESS</label><input type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com"></div><div><label>NUMBER OF ADULTS</label><input type="number" name="adults" min="1" max="10" value="{{ old('adults',1) }}" required></div></div>
<label>SPECIAL REQUESTS (OPTIONAL)</label><textarea name="special_requests" rows="3" maxlength="1000" placeholder="Let us know if you have any requests">{{ old('special_requests') }}</textarea>
<p class="muted" style="font-size:12px">No payment is collected on this website yet. Your reservation will be marked as pending until the hotel team reviews it.</p><button class="btn" type="submit">Send reservation request</button>
</form>@endif</div></section>
@endsection
