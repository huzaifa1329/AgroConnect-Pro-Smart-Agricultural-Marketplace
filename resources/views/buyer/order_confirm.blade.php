@extends('layouts.app')
@section('title','Order Confirmed!')
@section('content')
<div class="container py-5 text-center" style="max-width:580px">
 <i class="bi bi-check-circle-fill d-block mb-3" style="font-size:4rem;color:#2d6a4f"></i>
 <h2 class="fw-bold mb-2" style="font-family:'Playfair Display',serif">Order Placed!</h2>
 <p class="text-muted mb-1">Order <strong>#{{ $order->id }}</strong> has been placed successfully.</p>
 <p class="text-muted mb-4">Delivery to: <strong>{{ $order->zone?->name }} — {{ $order->zone?->city }}</strong></p>
 <div class="card p-4 text-start mb-4">
  <h6 class="fw-bold mb-3">Items Ordered</h6>
  @foreach($order->items as $item)
  <div class="d-flex justify-content-between mb-1 small">
   <span>{{ $item->crop?->name }} × {{ $item->quantity }} kg <span class="text-muted">({{ $item->crop?->farmer?->name }})</span></span>
   <span>PKR {{ number_format($item->price*$item->quantity,0) }}</span>
  </div>
  @endforeach
  <hr>
  <div class="d-flex justify-content-between fw-bold"><span>Total Paid</span><span style="color:#2d6a4f">PKR {{ number_format($order->total_amount,0) }}</span></div>
 </div>
 <div class="d-flex gap-3 justify-content-center">
  <a href="{{ route('buyer.orders') }}" class="btn btn-green px-4">View My Orders</a>
  <a href="{{ route('buyer.browse') }}" class="btn btn-outline-secondary px-4">Continue Shopping</a>
 </div>
</div>
@endsection
