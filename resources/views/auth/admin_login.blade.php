@extends('layouts.app')
@section('title','Admin Login - AgroConnect')
@section('content')
<div class="container py-5" style="max-width:420px">
 <div class="text-center mb-4">
  <i class="bi bi-shield-lock d-block" style="font-size:2.5rem;color:#2d6a4f"></i>
  <h2 class="fw-bold mt-2" style="font-family:'Playfair Display',serif">Admin Login</h2>
  <p class="text-muted">AgroConnect Administration</p>
 </div>
 <div class="card shadow-sm p-4">
  <form method="POST" action="{{ route('admin.login.post') }}">
   @csrf
   <div class="mb-3">
    <label class="form-label fw-semibold">Admin Email</label>
    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
   </div>
   <div class="mb-4">
    <label class="form-label fw-semibold">Password</label>
    <input type="password" name="password" class="form-control" required>
   </div>
   <button type="submit" class="btn btn-green w-100 py-2 fw-semibold"><i class="bi bi-shield-check me-2"></i>Login as Admin</button>
  </form>
  <hr>
  <p class="text-center text-muted small mb-0"><a href="{{ route('login') }}" class="text-green">← Back to user login</a></p>
 </div>
 <p class="text-center text-muted small mt-3">Test: admin@agro.com / admin123</p>
</div>
@endsection
