@extends('layouts.app')
@section('title','My Orders')
@section('content')
<div class="container py-4">
 <h3 class="fw-bold mb-4">My Orders</h3>
 @forelse($orders as $o)
 <div class="card mb-3 p-3">
  <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
   <div><span class="fw-bold">Order #{{ $o->id }}</span> <small class="text-muted ms-2">{{ $o->created_at->format('d M Y') }}</small></div>
   <div class="d-flex align-items-center gap-2">
    <span class="badge-{{ $o->status }}">{{ ucfirst($o->status) }}</span>
    <a href="{{ route('buyer.orders.show',$o) }}" class="btn btn-sm btn-outline-secondary">Details</a>
   </div>
  </div>
  <div class="text-muted small mb-2"><i class="bi bi-geo-alt me-1"></i>{{ $o->zone?->name }} — {{ $o->zone?->city }}</div>
  <div class="d-flex gap-2 align-items-center flex-wrap">
   @foreach($o->items->take(3) as $item)
   <span class="badge bg-light text-dark border">{{ $item->crop?->name ?? 'N/A' }} ×{{ $item->quantity }}kg</span>
   @endforeach
   @if($o->items->count()>3)<span class="text-muted small">+{{ $o->items->count()-3 }} more</span>@endif
  </div>
  <div class="text-end mt-2 fw-bold" style="color:#2d6a4f">PKR {{ number_format($o->total_amount,0) }}</div>
 </div>
 @empty
 <div class="text-center py-5"><i class="bi bi-receipt fs-1 text-muted d-block mb-3"></i><h5>No orders yet</h5><a href="{{ route('buyer.browse') }}" class="btn btn-green mt-2">Start Shopping</a></div>
 @endforelse
</div>
@endsection
