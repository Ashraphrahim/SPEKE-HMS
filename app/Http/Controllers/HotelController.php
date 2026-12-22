<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class HotelController {
 private array $modules = [
  'rooms'=>['title'=>'Rooms','table'=>'rooms','fields'=>['room_number'=>'Room number','room_type'=>'Room type','floor'=>'Floor','rate'=>'Rate (UGX)','status'=>'Status','max_guests'=>'Maximum guests','description'=>'Room description','image_url'=>'Room photo URL']],
  'guests'=>['title'=>'Guests','table'=>'guests','fields'=>['full_name'=>'Full name','phone'=>'Phone','email'=>'Email','nationality'=>'Nationality','id_number'=>'ID / Passport']],
  'reservations'=>['title'=>'Reservations','table'=>'reservations','fields'=>['guest_name'=>'Guest name','room_number'=>'Room number','check_in'=>'Check-in (YYYY-MM-DD)','check_out'=>'Check-out (YYYY-MM-DD)','adults'=>'Adults','status'=>'Status','total_amount'=>'Total (UGX)','booking_reference'=>'Booking reference','source'=>'Booking source']],
  'payments'=>['title'=>'Payments','table'=>'payments','fields'=>['guest_name'=>'Guest name','reference'=>'Reference','amount'=>'Amount (UGX)','method'=>'Method','paid_at'=>'Payment date']],
  'staff'=>['title'=>'Staff','table'=>'staff','fields'=>['full_name'=>'Full name','job_title'=>'Job title','phone'=>'Phone','email'=>'Email','salary'=>'Salary (UGX)']],
  'restaurant'=>['title'=>'Restaurant','table'=>'restaurant_orders','fields'=>['item_name'=>'Item','quantity'=>'Quantity','unit_price'=>'Unit price (UGX)','guest_name'=>'Guest / room','status'=>'Status']],
  'inventory'=>['title'=>'Inventory','table'=>'inventory','fields'=>['item_name'=>'Item','category'=>'Category','quantity'=>'Quantity','unit'=>'Unit','reorder_level'=>'Reorder level']],
 ];
 public function dashboard(){
  $counts=[]; foreach($this->modules as $key=>$m) $counts[$key]=DB::table($m['table'])->count();
  $recent=DB::table('reservations')->orderByDesc('id')->limit(5)->get();

  $todayRevenue=(float)DB::table('payments')->whereDate(DB::raw('COALESCE(paid_at, created_at)'),today())->sum('amount');
  $monthRevenue=(float)DB::table('payments')->whereYear(DB::raw('COALESCE(paid_at, created_at)'),now()->year)->whereMonth(DB::raw('COALESCE(paid_at, created_at)'),now()->month)->sum('amount');
  $totalRevenue=(float)DB::table('payments')->sum('amount');

  $revenueChart=[];
  for($i=5;$i>=0;$i--){
   $month=now()->startOfMonth()->subMonths($i);
   $amount=(float)DB::table('payments')
    ->whereYear(DB::raw('COALESCE(paid_at, created_at)'),$month->year)
    ->whereMonth(DB::raw('COALESCE(paid_at, created_at)'),$month->month)
    ->sum('amount');
   $revenueChart[]=['label'=>$month->format('M Y'),'amount'=>$amount];
  }
  $maxRevenue=max(array_column($revenueChart,'amount') ?: [0]);
  return view('dashboard',compact('counts','recent','todayRevenue','monthRevenue','totalRevenue','revenueChart','maxRevenue'));
 }
 public function index(string $module){
  abort_unless(isset($this->modules[$module]),404); $m=$this->modules[$module];
  $rows=DB::table($m['table'])->orderByDesc('id')->limit(200)->get();
  return view('module', ['module'=>$module,'meta'=>$m,'rows'=>$rows]);
 }
 public function store(Request $r,string $module){
  abort_unless(isset($this->modules[$module]),404); $m=$this->modules[$module]; $data=[];
  foreach($m['fields'] as $field=>$label) { $v=$r->input($field); if($v!==null && $v!=='') $data[$field]=$v; }
  if(!$data) return back()->withErrors(['form'=>'Please enter at least one value.']);
  $data['created_at']=now(); $data['updated_at']=now();
  DB::table($m['table'])->insert($data); return back()->with('success',$m['title'].' record saved.');
 }
 public function delete(string $module,int $id){
  abort_unless(isset($this->modules[$module]),404); DB::table($this->modules[$module]['table'])->where('id',$id)->delete();
  return back()->with('success','Record deleted.');
 }
}
