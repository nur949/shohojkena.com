<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
 public function index(Request $request)
 {
 $query = User::where('is_admin', false);
 if ($request->filled('search')) {
 $query->where('name', 'like', '%' . $request->search . '%')
 ->orWhere('email', 'like', '%' . $request->search . '%');
 }
 $customers = $query->withCount('orders')->latest()->paginate(15);
 return view('admin.customers.index', compact('customers'));
 }

 public function show(User $customer)
 {
 $orders = $customer->orders()->latest()->get();
 return view('admin.customers.show', compact('customer', 'orders'));
 }

 public function create()
 {
 return view('admin.customers.create');
 }

 public function store(Request $request)
 {
 $request->validate([
 'name' => 'required|string|max:255',
 'email' => 'required|string|email|max:255|unique:users',
 'phone' => 'nullable|string|max:20',
 'password' => 'required|string|min:8|confirmed',
 'address' => 'nullable|string',
 'city' => 'nullable|string|max:100',
 'postcode' => 'nullable|string|max:20',
 ]);

 User::create([
 'name' => $request->name,
 'email' => $request->email,
 'phone' => $request->phone,
 'password' => bcrypt($request->password),
 'address' => $request->address,
 'city' => $request->city,
 'postcode' => $request->postcode,
 'country' => 'Bangladesh',
 'is_admin' => false,
 'status' => $request->has('status') ? 1 : 1,
 ]);

 return redirect()->route('admin.customers.index')->with('success', 'Customer account created successfully.');
 }

 public function edit(User $customer)
 {
 return view('admin.customers.edit', compact('customer'));
 }

 public function update(Request $request, User $customer)
 {
 $request->validate([
 'name' => 'required|string|max:255',
 'email' => 'required|string|email|max:255|unique:users,email,' . $customer->id,
 'phone' => 'nullable|string|max:20',
 'password' => 'nullable|string|min:8|confirmed',
 'address' => 'nullable|string',
 'city' => 'nullable|string|max:100',
 'postcode' => 'nullable|string|max:20',
 ]);

 $data = [
 'name' => $request->name,
 'email' => $request->email,
 'phone' => $request->phone,
 'address' => $request->address,
 'city' => $request->city,
 'postcode' => $request->postcode,
 'status' => $request->has('status'),
 ];

 if ($request->filled('password')) {
 $data['password'] = bcrypt($request->password);
 }

 $customer->update($data);

 return redirect()->route('admin.customers.index')->with('success', 'Customer account updated successfully.');
 }

 public function destroy(User $customer)
 {
 $customer->delete();
 return redirect()->route('admin.customers.index')->with('success', 'Customer account deleted successfully.');
 }
}
