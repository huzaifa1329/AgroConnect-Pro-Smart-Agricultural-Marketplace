@extends('layouts.app')
@section('title','My Cart')
@section('content')
<div class="container py-4" style="max-width:900px">
 <h3 class="fw-bold mb-4"><i class="bi bi-cart3 me-2" style="color:#2d6a4f"></i>My Cart</h3>
 @if($cartItems->isEmpty())
  <div class="text-center py-5"><i class="bi bi-cart-x fs-1 text-muted d-block mb-3"></i><h5>Your cart is empty</h5><a href="{{ route('buyer.browse') }}" class="btn btn-green mt-2">Browse Crops</a></div>
 @else
 <div class="row g-4">
  <div class="col-lg-8">
   @foreach($cartItems as $item)
   <div class="card mb-3 p-3 d-flex flex-row align-items-center gap-3">
    @if($item->crop->image)<img src="{{ asset('storage/'.$item->crop->image) }}" style="width:70px;height:70px;object-fit:cover;border-radius:9px">@else<div style="width:70px;height:70px;background:#d8f3dc;border-radius:9px;display:flex;align-items:center;justify-content:center;"><i class="bi bi-flower2 fs-3 text-success"></i></div>@endif
    <div class="flex-grow-1">
     <div class="fw-semibold">{{ $item->crop->name }}</div>
     <small class="text-muted">{{ $item->crop->farmer?->name }} &nbsp;|&nbsp; {{ $item->crop->zone?->city ?? 'No zone' }}</small><br>
     <small style="color:#2d6a4f">PKR {{ number_format($item->crop->price,0) }} / kg</small>
    </div>
    <div class="d-flex align-items-center gap-2">
     <button class="btn btn-sm btn-outline-secondary" onclick="updateQty({{ $item->id }}, {{ max(1,$item->quantity-1) }})">−</button>
     <span class="fw-bold px-2">{{ $item->quantity }}</span>
     <button class="btn btn-sm btn-outline-secondary" onclick="updateQty({{ $item->id }}, {{ $item->quantity+1 }})">+</button>
    </div>
    <div class="text-end" style="min-width:90px"><div class="fw-bold" style="color:#2d6a4f">PKR {{ number_format($item->crop->price*$item->quantity,0) }}</div></div>
    <button class="btn btn-link text-danger p-1" onclick="removeItem({{ $item->id }})"><i class="bi bi-x-circle-fill fs-5"></i></button>
   </div>
   @endforeach
   <a href="{{ route('buyer.browse') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Continue Shopping</a>
  </div>
  <div class="col-lg-4">
   <div class="card p-4 sticky-top" style="top:80px">
    <h5 class="fw-bold mb-3">Summary</h5>
    <div class="d-flex justify-content-between mb-2"><span class="text-muted">Subtotal</span><span>PKR {{ number_format($total,0) }}</span></div>
    <hr>
    <div class="d-flex justify-content-between mb-4"><strong>Total</strong><strong style="color:#2d6a4f">PKR {{ number_format($total,0) }}</strong></div>
    <a href="{{ route('buyer.checkout') }}" class="btn btn-green w-100 py-2"><i class="bi bi-lock-fill me-2"></i>Checkout</a>
   </div>
  </div>
 </div>
 @endif
</div>
@endsection
@section('scripts')
<script>
function updateQty(cartId, qty) {
 fetch('{{ route("buyer.cart.update") }}', {method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},body:JSON.stringify({cart_id:cartId,quantity:qty})}).then(()=>location.reload());
}
function removeItem(cartId) {
 fetch('{{ route("buyer.cart.remove") }}', {method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},body:JSON.stringify({cart_id:cartId})}).then(()=>location.reload());
}
</script>
@endsection
