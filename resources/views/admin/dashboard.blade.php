@extends('layouts.sidebar')
@section('title','Admin Dashboard')
@section('sidebar-links')
<a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard')?'active':'' }}"><i class="bi bi-speedometer2"></i>Dashboard</a>
<a href="{{ route('admin.users') }}"     class="{{ request()->routeIs('admin.users')?'active':'' }}"><i class="bi bi-people"></i>Users</a>
<a href="{{ route('admin.crops') }}"     class="{{ request()->routeIs('admin.crops')?'active':'' }}"><i class="bi bi-flower2"></i>Crops</a>
<a href="{{ route('admin.orders') }}"    class="{{ request()->routeIs('admin.orders')?'active':'' }}"><i class="bi bi-receipt"></i>Orders</a>
@endsection
@section('content')
<div class="topbar"><div><h5 class="mb-0 fw-bold">Admin Dashboard</h5><small class="text-muted">{{ now()->format('d M Y') }}</small></div></div>
<div class="content-area">
 <div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3"><div class="stat-card"><div class="stat-icon si-green"><i class="bi bi-flower2"></i></div><div><div class="stat-label">Farmers</div><div class="stat-value">{{ $totalFarmers }}</div></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="stat-card"><div class="stat-icon si-blue"><i class="bi bi-people"></i></div><div><div class="stat-label">Buyers</div><div class="stat-value">{{ $totalBuyers }}</div></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="stat-card"><div class="stat-icon si-orange"><i class="bi bi-receipt"></i></div><div><div class="stat-label">Orders</div><div class="stat-value">{{ $totalOrders }}</div></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="stat-card"><div class="stat-icon si-red"><i class="bi bi-cash-stack"></i></div><div><div class="stat-label">Revenue</div><div class="stat-value">PKR {{ number_format($totalRevenue,0) }}</div></div></div></div>
 </div>
 <div class="row g-4 mb-4">
  <div class="col-md-6">
   <div class="card"><div class="card-header bg-white fw-bold">Top Selling Crops</div>
    <div class="table-responsive"><table class="table mb-0"><thead><tr><th>Crop</th><th>Farmer</th><th>Units Sold</th></tr></thead><tbody>
    @forelse($topCrops as $tc)
    <tr><td>{{ $tc->crop?->name ?? 'N/A' }}</td><td>{{ $tc->crop?->farmer?->name ?? '-' }}</td><td>{{ $tc->total_sold }}</td></tr>
    @empty<tr><td colspan="3" class="text-center text-muted py-3">No data yet</td></tr>@endforelse
    </tbody></table></div>
   </div>
  </div>
  <div class="col-md-6">
   <div class="card"><div class="card-header bg-white d-flex justify-content-between align-items-center fw-bold">Recent Orders<a href="{{ route('admin.orders') }}" class="btn btn-sm btn-outline-secondary">View All</a></div>
    <div class="table-responsive"><table class="table mb-0"><thead><tr><th>#</th><th>Buyer</th><th>Amount</th><th>Status</th></tr></thead><tbody>
    @forelse($recentOrders as $o)
    <tr><td>#{{ $o->id }}</td><td>{{ $o->buyer?->name }}</td><td>PKR {{ number_format($o->total_amount,0) }}</td><td><span class="badge-{{ $o->status }}">{{ ucfirst($o->status) }}</span></td></tr>
    @empty<tr><td colspan="4" class="text-center text-muted py-3">No orders</td></tr>@endforelse
    </tbody></table></div>
   </div>
  </div>
 </div>
 @if($pendingOrders > 0)
 <div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-2"></i>{{ $pendingOrders }} pending order(s) need attention. <a href="{{ route('admin.orders') }}?status=pending" class="fw-bold">View →</a></div>
 @endif
</div>
@endsection
