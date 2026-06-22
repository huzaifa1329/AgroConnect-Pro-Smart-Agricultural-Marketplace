@extends('layouts.sidebar')
@section('title','Orders')
@section('sidebar-links')
<a href="{{ route('farmer.dashboard') }}"><i class="bi bi-speedometer2"></i>Dashboard</a>
<a href="{{ route('farmer.crops') }}"><i class="bi bi-flower2"></i>My Crops</a>
<a href="{{ route('farmer.crops.create') }}"><i class="bi bi-plus-circle"></i>Add Crop</a>
<a href="{{ route('farmer.orders') }}" class="active"><i class="bi bi-receipt"></i>Orders</a>
@endsection
@section('content')
<div class="topbar"><h5 class="mb-0 fw-bold">My Orders</h5></div>
<div class="content-area">
 @forelse($orders as $o)
 <div class="card mb-3 p-3">
  <div class="d-flex justify-content-between align-items-center mb-2">
   <span class="fw-bold">Order #{{ $o->id }}</span>
   <span class="badge-{{ $o->status }}">{{ ucfirst($o->status) }}</span>
  </div>
  <div class="text-muted small mb-2"><i class="bi bi-person me-1"></i>{{ $o->buyer?->name }} &nbsp;|&nbsp; <i class="bi bi-geo-alt me-1"></i>{{ $o->zone?->name }} — {{ $o->zone?->city }} &nbsp;|&nbsp; {{ $o->created_at->format('d M Y') }}</div>
  <table class="table table-sm mb-2"><thead><tr><th>Crop</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr></thead><tbody>
  @foreach($o->items as $item)
  <tr><td>{{ $item->crop?->name }}</td><td>{{ $item->quantity }} kg</td><td>PKR {{ number_format($item->price,0) }}</td><td>PKR {{ number_format($item->price * $item->quantity,0) }}</td></tr>
  @endforeach
  </tbody></table>
  <div class="text-end fw-bold">Total: PKR {{ number_format($o->total_amount,0) }}</div>
 </div>
 @empty
 <div class="text-center py-5"><i class="bi bi-receipt fs-1 text-muted d-block mb-3"></i><h5 class="text-muted">No orders yet</h5></div>
 @endforelse
</div>
@endsection
