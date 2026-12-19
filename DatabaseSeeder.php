<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
 public function run(): void {
  if(!DB::table('users')->where('email',env('ADMIN_EMAIL','admin@spekehotel.com'))->exists())
   DB::table('users')->insert(['name'=>'SPEKE Administrator','email'=>env('ADMIN_EMAIL','admin@spekehotel.com'),'password'=>Hash::make(env('ADMIN_PASSWORD','ChangeMe123!')),'role'=>'admin','created_at'=>now(),'updated_at'=>now()]);
 }
}
