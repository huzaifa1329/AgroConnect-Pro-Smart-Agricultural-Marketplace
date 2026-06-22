@extends('layouts.app')
@section('title','AgroConnect - Farm Fresh Marketplace')
@section('content')
<div style="background:linear-gradient(135deg,#1b4332,#2d6a4f);color:#fff;padding:5rem 0 4rem">
 <div class="container text-center">
  <i class="bi bi-flower1 d-block" style="font-size:3.5rem;color:#52b788"></i>
  <h1 style="font-family:'Playfair Display',serif;font-size:3rem" class="mt-3 mb-3">AgroConnect</h1>
  <p class="lead mb-4 opacity-75">Connecting farmers directly with buyers — fresh produce, fair prices.</p>
  <div class="d-flex gap-3 justify-content-center flex-wrap">
   <a href="{{ route('register') }}" class="btn btn-accent btn-lg px-4"><i class="bi bi-person-plus me-2"></i>Join Now</a>
   <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4"><i class="bi bi-box-arrow-in-right me-2"></i>Login</a>
   <a href="{{ route('admin.login') }}" class="btn btn-outline-light btn-lg px-4"><i class="bi bi-shield me-2"></i>Admin</a>
  </div>
 </div>
</div>
<div class="container py-5">
 <div class="row g-4 text-center">
  <div class="col-md-4">
   <div class="card p-4 h-100 border-0 shadow-sm">
    <i class="bi bi-flower2 fs-1 mb-3" style="color:#2d6a4f"></i>
    <h5 class="fw-bold">For Farmers</h5>
    <p class="text-muted">List your crops, set prices, and reach buyers directly without middlemen.</p>
   </div>
  </div>
  <div class="col-md-4">
   <div class="card p-4 h-100 border-0 shadow-sm">
    <i class="bi bi-bag-heart fs-1 mb-3" style="color:#f4a261"></i>
    <h5 class="fw-bold">For Buyers</h5>
    <p class="text-muted">Browse fresh crops, compare prices, and order directly from local farmers.</p>
   </div>
  </div>
  <div class="col-md-4">
   <div class="card p-4 h-100 border-0 shadow-sm">
    <i class="bi bi-truck fs-1 mb-3" style="color:#52b788"></i>
    <h5 class="fw-bold">Zone Delivery</h5>
    <p class="text-muted">Select your delivery zone at checkout for accurate delivery to your city.</p>
   </div>
  </div>
 </div>
</div>
@endsection
