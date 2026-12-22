@extends('public.layout')
@section('title','SPEKE HOTEL | Book Your Stay')
@section('content')
<section class="hero"><div class="hero-inner"><div class="eyebrow">Welcome to SPEKE HOTEL</div><h1>A comfortable stay. A memorable experience.</h1><p>Discover a welcoming place to relax, recharge and enjoy thoughtful hospitality. Explore our rooms and reserve your stay directly with us.</p><a class="btn gold" href="#reserve">Find your room</a></div></section>
<section class="section" id="reserve"><div class="container"><div class="eyebrow" style="color:#a77d3f">Plan your visit</div><h2>Find your stay</h2><p class="lead">Choose your dates to see rooms available for your visit.</p>
<div class="booking-panel"><form method="get" action="/stay/booking"><div class="fields"><div><label>CHECK-IN</label><input type="date" name="check_in" min="{{ date('Y-m-d') }}" required></div><div><label>CHECK-OUT</label><input type="date" name="check_out" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required></div><div style="display:flex;align-items:end"><button class="btn" type="submit">Check availability</button></div></div></form></div>
</div></section>
<section class="section soft" id="rooms"><div class="container"><div class="eyebrow" style="color:#a77d3f">Stay with us</div><h2>Our rooms</h2><p class="lead">Explore the accommodation options currently listed by the hotel.</p>
@if($rooms->isEmpty())<div class="empty">Our room information is being updated. Please contact the hotel for assistance.</div>@else<div class="room-grid">
@foreach($rooms as $room)
<div class="room-card"><img src="{{ $room->image_url ?: 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=900&q=80' }}" alt="Hotel room" loading="lazy"><div class="room-body"><h3>{{ $room->room_type }}</h3><p class="muted">Room {{ $room->room_number }} · Up to {{ $room->max_guests ?? 2 }} guests</p><div class="price">UGX {{ number_format($room->rate) }} <small>/ night</small></div><p class="muted">{{ $room->description ?: 'A welcoming room prepared for a relaxing hotel stay.' }}</p></div></div>
@endforeach
</div>@endif</div></section>
<section class="section" id="about"><div class="container"><div class="eyebrow" style="color:#a77d3f">Your stay matters</div><h2>Welcome to SPEKE HOTEL</h2><p class="lead" style="max-width:720px">We look forward to welcoming you. Use our online reservation service to request your room and dates. Your booking will be confirmed by the hotel team.</p><a class="btn" href="#reserve">Make a reservation</a></div></section>
@endsection
