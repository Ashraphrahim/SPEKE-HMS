@extends('layout')
@section('content')
<h1>Dashboard</h1>
<p class="muted">SPEKE Hotel — operations and financial overview</p>

<h2 style="margin-top:24px">Revenue overview</h2>
<div class="grid">
 <div class="card"><div class="muted">Collected today</div><div class="num" style="font-size:24px">UGX {{number_format($todayRevenue)}}</div></div>
 <div class="card"><div class="muted">Collected this month</div><div class="num" style="font-size:24px">UGX {{number_format($monthRevenue)}}</div></div>
 <div class="card"><div class="muted">All-time collections</div><div class="num" style="font-size:24px">UGX {{number_format($totalRevenue)}}</div></div>
</div>

<div class="card" style="margin-top:8px">
 <h2>Revenue trend — last 6 months</h2>
 <p class="muted" style="font-size:12px">Based on payments recorded in the Payments section. Amounts are in UGX.</p>
 <div style="display:flex;align-items:flex-end;gap:12px;height:210px;padding:12px 4px 0;border-bottom:1px solid #e5ebf2">
 @foreach($revenueChart as $point)
  @php($barHeight = $maxRevenue > 0 ? max(4, ($point['amount'] / $maxRevenue) * 160) : 4)
  <div style="flex:1;min-width:0;height:100%;display:flex;flex-direction:column;justify-content:flex-end;align-items:center;gap:7px">
   <div style="font-size:10px;color:#526277;text-align:center;overflow-wrap:anywhere">{{number_format($point['amount']/1000000,1)}}m</div>
   <div title="UGX {{number_format($point['amount'])}}" style="width: min(100%,46px);height:{{$barHeight}}px;min-height:4px;background:linear-gradient(180deg,#328bd0,#1769aa);border-radius:7px 7px 2px 2px"></div>
   <div style="font-size:10px;color:#718096;text-align:center;white-space:nowrap">{{$point['label']}}</div>
  </div>
 @endforeach
 </div>
</div>

<h2 style="margin-top:26px">Hotel operations</h2>
<div class="grid">
 @foreach(['rooms'=>'Rooms','guests'=>'Guests','reservations'=>'Reservations','payments'=>'Payment records','staff'=>'Staff','restaurant'=>'Restaurant orders','inventory'=>'Inventory items'] as $k=>$label)
 <div class="card"><div>{{$label}}</div><div class="num">{{$counts[$k]}}</div></div>
 @endforeach
</div>
<div class="card"><h2>Recent reservations</h2><div style="overflow-x:auto"><table><tr><th>Guest</th><th>Room</th><th>Check-in</th><th>Check-out</th><th>Status</th><th>Source</th></tr>@forelse($recent as $r)<tr><td>{{$r->guest_name}}</td><td>{{$r->room_number}}</td><td>{{$r->check_in}}</td><td>{{$r->check_out}}</td><td>{{$r->status}}</td><td>{{strtoupper($r->source ?? 'admin')}}</td></tr>@empty<tr><td colspan="6" class="muted">No reservations recorded yet.</td></tr>@endforelse</table></div></div>
@endsection
