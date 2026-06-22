@extends('layouts.app')
@section('title','Login - AgroConnect')
@section('content')
<div class="container py-5" style="max-width:420px">
 <div class="text-center mb-4">
  <i class="bi bi-flower1 d-block" style="font-size:2.5rem;color:#2d6a4f"></i>
  <h2 class="fw-bold mt-2" style="font-family:'Playfair Display',serif">Welcome Back</h2>
  <p class="text-muted">Sign in to AgroConnect</p>
 </div>
 <div class="card shadow-sm p-4">
  <form method="POST" action="{{ route('login.post') }}">
   @csrf
   <div class="mb-3">
    <label class="form-label fw-semibold">Email</label>
    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
   </div>
   <div class="mb-4">
    <label class="form-label fw-semibold">Password</label>
    <input type="password" name="password" class="form-control" required>
   </div>
   <button type="submit" class="btn btn-green w-100 py-2 fw-semibold"><i class="bi bi-box-arrow-in-right me-2"></i>Login</button>
  </form>
  <hr>
  <p class="text-center text-muted small mb-0">No account? <a href="{{ route('register') }}" class="text-green fw-semibold">Register</a></p>
  <p class="text-center text-muted small mt-2 mb-0">Admin? <a href="{{ route('admin.login') }}" class="text-green fw-semibold">Admin Login</a></p>
 </div>
</div>
@endsection
