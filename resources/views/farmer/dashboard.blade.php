@extends('layouts.sidebar')
@section('title','Farmer Dashboard')
@section('sidebar-links')
<a href="{{ route('farmer.dashboard') }}" class="active"><i class="bi bi-speedometer2"></i>Dashboard</a>
<a href="{{ route('farmer.crops') }}"><i class="bi bi-flower2"></i>My Crops</a>
<a href="{{ route('farmer.crops.create') }}"><i class="bi bi-plus-circle"></i>Add Crop</a>
<a href="{{ route('farmer.orders') }}"><i class="bi bi-receipt"></i>Orders</a>
@endsection
@section('content')
<div class="topbar"><div><h5 class="mb-0 fw-bold">My Farm Dashboard</h5><small class="text-muted">Welcome, {{ auth()->user()->name }}</small></div>
<a href="{{ route('farmer.crops.create') }}" class="btn btn-green btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Crop</a></div>
<div class="content-area">
 <div class="row g-3 mb-4">
  <div class="col-sm-4"><div class="stat-card"><div class="stat-icon si-green"><i class="bi bi-flower2"></i></div><div><div class="stat-label">My Crops</div><div class="stat-value">{{ $cropCount }}</div></div></div></div>
  <div class="col-sm-4"><div class="stat-card"><div class="stat-icon si-orange"><i class="bi bi-receipt"></i></div><div><div class="stat-label">Orders</div><div class="stat-value">{{ $orderStats->total ?? 0 }}</div></div></div></div>
  <div class="col-sm-4"><div class="stat-card"><div class="stat-icon si-blue"><i class="bi bi-cash-stack"></i></div><div><div class="stat-label">Revenue</div><div class="stat-value">PKR {{ number_format($orderStats->revenue ?? 0,0) }}</div></div></div></div>
 </div>
 <div class="row g-4">
  <div class="col-lg-6">
   <div class="card"><div class="card-header bg-white d-flex justify-content-between align-items-center fw-bold">Recent Crops<a href="{{ route('farmer.crops') }}" class="btn btn-sm btn-outline-secondary">All</a></div>
    <div class="table-responsive"><table class="table mb-0"><thead><tr><th>Crop</th><th>Price</th><th>Qty</th><th>Zone</th></tr></thead><tbody>
    @forelse($recentCrops as $c)
    <tr><td class="fw-semibold">{{ $c->name }}</td><td>PKR {{ number_format($c->price,0) }}</td><td>{{ $c->quantity }}</td><td>{{ $c->zone?->city ?? '-' }}</td></tr>
    @empty<tr><td colspan="4" class="text-center py-3 text-muted">No crops yet. <a href="{{ route('farmer.crops.create') }}">Add one!</a></td></tr>@endforelse
    </tbody></table></div>
   </div>
  </div>
  <div class="col-lg-6">
   <div class="card"><div class="card-header bg-white d-flex justify-content-between align-items-center fw-bold">Recent Orders<a href="{{ route('farmer.orders') }}" class="btn btn-sm btn-outline-secondary">All</a></div>
    <div class="table-responsive"><table class="table mb-0"><thead><tr><th>#</th><th>Buyer</th><th>Amount</th><th>Status</th></tr></thead><tbody>
    @forelse($recentOrders as $o)
    <tr><td>#{{ $o->id }}</td><td>{{ $o->buyer?->name }}</td><td>PKR {{ number_format($o->total_amount,0) }}</td><td><span class="badge-{{ $o->status }}">{{ ucfirst($o->status) }}</span></td></tr>
    @empty<tr><td colspan="4" class="text-center py-3 text-muted">No orders yet</td></tr>@endforelse
    </tbody></table></div>
   </div>
  </div>
 </div>
</div>
@endsection
