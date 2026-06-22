@extends('layouts.app')
@section('title','Buyer Dashboard')
@section('content')
<div class="container py-4">
 <div class="d-flex justify-content-between align-items-center mb-4">
  <div><h3 class="fw-bold mb-0">My Dashboard</h3><small class="text-muted">Welcome back, {{ auth()->user()->name }}</small></div>
  <a href="{{ route('buyer.browse') }}" class="btn btn-green"><i class="bi bi-search me-1"></i>Browse Crops</a>
 </div>
 <div class="row g-3 mb-4">
  <div class="col-sm-4"><div class="card p-3 d-flex flex-row align-items-center gap-3 border-0 shadow-sm"><div class="stat-icon si-green" style="width:46px;height:46px;border-radius:10px;background:#d8f3dc;display:flex;align-items:center;justify-content:center;font-size:1.2rem;color:#2d6a4f"><i class="bi bi-cart3"></i></div><div><div style="font-size:.76rem;color:#6c757d;text-transform:uppercase">Cart Items</div><div style="font-size:1.45rem;font-weight:700">{{ $cartCount }}</div></div></div></div>
  <div class="col-sm-4"><div class="card p-3 d-flex flex-row align-items-center gap-3 border-0 shadow-sm"><div style="width:46px;height:46px;border-radius:10px;background:#fef3e2;display:flex;align-items:center;justify-content:center;font-size:1.2rem;color:#e67e22"><i class="bi bi-receipt"></i></div><div><div style="font-size:.76rem;color:#6c757d;text-transform:uppercase">Orders</div><div style="font-size:1.45rem;font-weight:700">{{ $orderCount }}</div></div></div></div>
  <div class="col-sm-4"><div class="card p-3 d-flex flex-row align-items-center gap-3 border-0 shadow-sm"><div style="width:46px;height:46px;border-radius:10px;background:#e8f4fd;display:flex;align-items:center;justify-content:center;font-size:1.2rem;color:#2980b9"><i class="bi bi-cash-stack"></i></div><div><div style="font-size:.76rem;color:#6c757d;text-transform:uppercase">Total Spent</div><div style="font-size:1.45rem;font-weight:700">PKR {{ number_format($totalSpent,0) }}</div></div></div></div>
 </div>
 <div class="row g-4">
  <div class="col-lg-7">
   <div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center fw-bold">Recent Orders<a href="{{ route('buyer.orders') }}" class="btn btn-sm btn-outline-secondary">View All</a></div>
    <div class="table-responsive"><table class="table mb-0"><thead><tr><th>#</th><th>Items</th><th>Amount</th><th>Status</th><th></th></tr></thead><tbody>
    @forelse($recentOrders as $o)
    <tr>
     <td>#{{ $o->id }}</td>
     <td>{{ $o->items->count() }} item(s)</td>
     <td>PKR {{ number_format($o->total_amount,0) }}</td>
     <td><span class="badge-{{ $o->status }}">{{ ucfirst($o->status) }}</span></td>
     <td><a href="{{ route('buyer.orders.show',$o) }}" class="btn btn-sm btn-outline-secondary">View</a></td>
    </tr>
    @empty<tr><td colspan="5" class="text-center py-3 text-muted">No orders yet</td></tr>@endforelse
    </tbody></table></div>
   </div>
  </div>
  <div class="col-lg-5">
   <div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold">Featured Crops</div>
    <div class="list-group list-group-flush">
    @forelse($featured as $c)
    <div class="list-group-item d-flex align-items-center gap-3">
     @if($c->image)<img src="{{ asset('storage/'.$c->image) }}" style="width:42px;height:42px;object-fit:cover;border-radius:7px">
     @else<div style="width:42px;height:42px;background:#d8f3dc;border-radius:7px;display:flex;align-items:center;justify-content:center;"><i class="bi bi-flower2 text-success"></i></div>@endif
     <div class="flex-grow-1">
      <div class="fw-semibold">{{ $c->name }}</div>
      <small class="text-muted">{{ $c->farmer?->name }}</small>
     </div>
     <span class="fw-bold" style="color:#2d6a4f">PKR {{ number_format($c->price,0) }}</span>
    </div>
    @empty<div class="list-group-item text-muted text-center py-3">No crops available</div>@endforelse
    </div>
    <div class="card-footer bg-white text-center"><a href="{{ route('buyer.browse') }}" class="btn btn-green btn-sm">Browse All Crops</a></div>
   </div>
  </div>
 </div>
</div>
@endsection
