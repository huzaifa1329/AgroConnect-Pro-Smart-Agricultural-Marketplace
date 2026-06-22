@extends('layouts.app')
@section('title','Order #{{ $order->id }}')
@section('content')
<div class="container py-4" style="max-width:760px">
 <div class="d-flex align-items-center gap-3 mb-4">
  <a href="{{ route('buyer.orders') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
  <h3 class="fw-bold mb-0">Order #{{ $order->id }}</h3>
  <span class="badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
 </div>
 <div class="card p-4 mb-3">
  <div class="row">
   <div class="col-sm-6 mb-3"><small class="text-muted d-block">Delivery Zone</small><strong>{{ $order->zone?->name }} — {{ $order->zone?->city }}</strong></div>
   <div class="col-sm-6 mb-3"><small class="text-muted d-block">Ordered On</small><strong>{{ $order->created_at->format('d M Y, h:i A') }}</strong></div>
  </div>
 </div>
 <div class="card p-4 mb-3">
  <h5 class="fw-bold mb-3">Items</h5>
  <table class="table"><thead><tr><th>Crop</th><th>Farmer</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr></thead><tbody>
  @foreach($order->items as $item)
  <tr>
   <td class="fw-semibold">{{ $item->crop?->name }}</td>
   <td>{{ $item->crop?->farmer?->name }}</td>
   <td>{{ $item->quantity }} kg</td>
   <td>PKR {{ number_format($item->price,0) }}</td>
   <td>PKR {{ number_format($item->price*$item->quantity,0) }}</td>
  </tr>
  @endforeach
  </tbody><tfoot><tr><th colspan="4" class="text-end">Total</th><th style="color:#2d6a4f">PKR {{ number_format($order->total_amount,0) }}</th></tr></tfoot></table>
 </div>
</div>
@endsection
