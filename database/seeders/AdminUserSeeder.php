<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
 public function run(): void
 {
 // Create Super Admin with user credentials
 User::updateOrCreate(
 ['email' => 'nurjamalbabu949@gmail.com'],
 [
 'name' => 'Super Admin',
 'password' => bcrypt('#*nur9jamaL0978'),
 'is_admin' => true,
 'phone' => '+8801739391331',
 'address' => 'Savar, Dhaka',
 'city' => 'Dhaka',
 'status' => true,
 'email_verified_at' => now(),
 ]
 );

 // Keep a customer account to avoid foreign key violations in reviews/orders seeding
 User::updateOrCreate(
 ['email' => 'customer@shohojkena.com'],
 [
 'name' => 'Demo Customer',
 'password' => bcrypt('password'),
 'is_admin' => false,
 'phone' => '+8801711111111',
 'address' => 'Dhanmondi, Dhaka',
 'city' => 'Dhaka',
 'status' => true,
 'email_verified_at' => now(),
 ]
 );
 }
}
