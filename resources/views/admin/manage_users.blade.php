@extends('layouts.sidebar')
@section('title','Manage Users')
@section('sidebar-links')
<a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i>Dashboard</a>
<a href="{{ route('admin.users') }}" class="active"><i class="bi bi-people"></i>Users</a>
<a href="{{ route('admin.crops') }}"><i class="bi bi-flower2"></i>Crops</a>
<a href="{{ route('admin.orders') }}"><i class="bi bi-receipt"></i>Orders</a>
@endsection
@section('content')
<div class="topbar"><h5 class="mb-0 fw-bold">Manage Users</h5></div>
<div class="content-area">
 <div class="card mb-3 p-3">
  <form method="GET" class="d-flex gap-2 flex-wrap">
   <input type="text" name="search" class="form-control" style="width:220px" placeholder="Search name or email..." value="{{ request('search') }}">
   <select name="role" class="form-select" style="width:140px">
    <option value="">All Roles</option>
    <option value="farmer" {{ request('role')==='farmer'?'selected':'' }}>Farmers</option>
    <option value="buyer"  {{ request('role')==='buyer'?'selected':'' }}>Buyers</option>
   </select>
   <button class="btn btn-green">Filter</button>
   <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary">Clear</a>
  </form>
 </div>
 <div class="card">
  <div class="table-responsive">
   <table class="table mb-0"><thead><tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead>
   <tbody>
   @forelse($users as $u)
   <tr>
    <td>{{ $u->id }}</td><td class="fw-semibold">{{ $u->name }}</td><td>{{ $u->email }}</td>
    <td>{{ ucfirst($u->role) }}</td>
    <td><span class="badge-{{ $u->status }}">{{ ucfirst($u->status) }}</span></td>
    <td>{{ $u->created_at->format('d M Y') }}</td>
    <td>
     <a href="{{ route('admin.users.toggle', $u) }}" class="btn btn-sm {{ $u->status==='active'?'btn-warning':'btn-success' }}">{{ $u->status==='active'?'Ban':'Unban' }}</a>
     <form method="POST" action="{{ route('admin.users.destroy',$u) }}" class="d-inline">@csrf @method('DELETE')
      <button class="btn btn-sm btn-danger" onclick="return confirm('Delete user?')">Del</button>
     </form>
    </td>
   </tr>
   @empty<tr><td colspan="7" class="text-center py-4 text-muted">No users found</td></tr>@endforelse
   </tbody></table>
  </div>
 </div>
</div>
@endsection
