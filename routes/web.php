<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\PublicBookingController;

Route::get('/stay',[PublicBookingController::class,'home'])->name('public.home');
Route::get('/stay/booking',[PublicBookingController::class,'bookingForm'])->name('public.booking.form');
Route::post('/stay/booking',[PublicBookingController::class,'store'])->name('public.booking.store');
Route::get('/stay/booking/{reference}',[PublicBookingController::class,'confirmation'])->name('public.booking.confirmation');

Route::get('/login',[AuthController::class,'form'])->name('login');
Route::post('/login',[AuthController::class,'login']);
Route::post('/logout',[AuthController::class,'logout']);
Route::middleware('auth')->group(function(){
 Route::get('/',[HotelController::class,'dashboard']);
 Route::get('/settings/password',[AuthController::class,'passwordForm']);
 Route::post('/settings/password',[AuthController::class,'changePassword']);
 Route::get('/{module}',[HotelController::class,'index'])->whereIn('module',['rooms','guests','reservations','payments','staff','restaurant','inventory']);
 Route::post('/{module}',[HotelController::class,'store'])->whereIn('module',['rooms','guests','reservations','payments','staff','restaurant','inventory']);
 Route::delete('/{module}/{id}',[HotelController::class,'delete'])->whereIn('module',['rooms','guests','reservations','payments','staff','restaurant','inventory']);
});
