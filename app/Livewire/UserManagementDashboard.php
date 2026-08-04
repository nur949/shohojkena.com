<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class UserManagementDashboard extends Component
{
 use WithPagination;

 public $search = '';
 public $status = 'all';

 // Query parameters in URL to keep state on reload/share
 protected $queryString = [
 'search' => ['except' => ''],
 'status' => ['except' => 'all'],
 ];

 public function updatingSearch()
 {
 $this->resetPage();
 }

 public function updatingStatus()
 {
 $this->resetPage();
 }

 public function clearFilters()
 {
 $this->search = '';
 $this->status = 'all';
 $this->resetPage();
 }

 public function toggleUserStatus($userId)
 {
 $user = User::find($userId);
 if ($user) {
 $user->status = !$user->status;
 $user->save();
 
 // Dispatch browser event for toast notification
 $this->dispatch('toast', [
 'type' => 'success',
 'message' => 'User status updated successfully!'
 ]);
 }
 }

 public function render()
 {
 $query = User::query();

 // 1. Search Filter (name, email, phone)
 if (!empty(trim($this->search))) {
 $searchTerm = '%' . trim($this->search) . '%';
 $query->where(function ($q) use ($searchTerm) {
 $q->where('name', 'like', $searchTerm)
 ->orWhere('email', 'like', $searchTerm)
 ->orWhere('phone', 'like', $searchTerm);
 });
 }

 // 2. Status Filter
 if ($this->status !== 'all') {
 $statusCode = ($this->status === 'active') ? 1 : 0;
 $query->where('status', $statusCode);
 }

 $users = $query->latest()->paginate(10);

 // Map status integer back to text for adaptive table compatibility
 foreach ($users as $user) {
 $user->status_text = $user->status ? 'active' : 'suspended';
 }

 return view('livewire.user-management-dashboard', [
 'users' => $users
 ]);
 }
}
