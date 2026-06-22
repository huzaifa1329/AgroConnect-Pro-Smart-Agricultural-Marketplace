@extends('layouts.app')
@section('title','Checkout')
@section('content')
<div class="container py-4" style="max-width:860px">
 <h3 class="fw-bold mb-4">Checkout</h3>
 <div class="row g-4">
  <div class="col-md-7">
   <div class="card p-4">
    <h5 class="fw-bold mb-3">Select Delivery Zone</h5>
    <form method="POST" action="{{ route('buyer.checkout.store') }}">
     @csrf
     <div class="mb-4">
      @foreach($zones as $z)
      <div class="form-check mb-2">
       <input class="form-check-input" type="radio" name="zone_id" id="z{{$z->id}}" value="{{ $z->id }}" {{ old('zone_id')==$z->id?'checked':'' }} required>
       <label class="form-check-label" for="z{{$z->id}}"><strong>{{ $z->name }}</strong> — {{ $z->city }}</label>
      </div>
      @endforeach
      @error('zone_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
     </div>
     <button type="submit" class="btn btn-green w-100 py-2 fw-semibold"><i class="bi bi-check-circle me-2"></i>Place Order</button>
    </form>
   </div>
  </div>
  <div class="col-md-5">
   <div class="card p-4">
    <h5 class="fw-bold mb-3">Order Summary</h5>
    @foreach($cartItems as $item)
    <div class="d-flex justify-content-between mb-2 small">
     <span>{{ $item->crop->name }} × {{ $item->quantity }} kg</span>
     <span>PKR {{ number_format($item->crop->price * $item->quantity,0) }}</span>
    </div>
    @endforeach
    <hr>
    <div class="d-flex justify-content-between fw-bold"><span>Total</span><span style="color:#2d6a4f">PKR {{ number_format($total,0) }}</span></div>
   </div>
  </div>
 </div>
</div>
@endsection
