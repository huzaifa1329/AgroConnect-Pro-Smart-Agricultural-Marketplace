@extends('layouts.app')
@section('title','Register - AgroConnect')
@section('content')
<div class="container py-5" style="max-width:460px">
 <div class="text-center mb-4">
  <i class="bi bi-person-plus d-block" style="font-size:2.5rem;color:#2d6a4f"></i>
  <h2 class="fw-bold mt-2" style="font-family:'Playfair Display',serif">Create Account</h2>
  <p class="text-muted">Join AgroConnect as a Farmer or Buyer</p>
 </div>
 <div class="card shadow-sm p-4">
  <form method="POST" action="{{ route('register.post') }}">
   @csrf
   <div class="mb-3">
    <label class="form-label fw-semibold">Full Name</label>
    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
   </div>
   <div class="mb-3">
    <label class="form-label fw-semibold">Email</label>
    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
   </div>
   <div class="mb-3">
    <label class="form-label fw-semibold">I am a...</label>
    <div class="d-flex gap-4">
     <div class="form-check">
      <input class="form-check-input" type="radio" name="role" id="r_farmer" value="farmer" {{ old('role','buyer')==='farmer'?'checked':'' }}>
      <label class="form-check-label" for="r_farmer"><i class="bi bi-flower2 me-1"></i>Farmer</label>
     </div>
     <div class="form-check">
      <input class="form-check-input" type="radio" name="role" id="r_buyer" value="buyer" {{ old('role','buyer')==='buyer'?'checked':'' }}>
      <label class="form-check-label" for="r_buyer"><i class="bi bi-bag me-1"></i>Buyer</label>
     </div>
    </div>
    @error('role')<div class="text-danger small">{{ $message }}</div>@enderror
   </div>
   <div class="mb-3">
    <label class="form-label fw-semibold">Password</label>
    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
   </div>
   <div class="mb-4">
    <label class="form-label fw-semibold">Confirm Password</label>
    <input type="password" name="password_confirmation" class="form-control" required>
   </div>
   <button type="submit" class="btn btn-green w-100 py-2 fw-semibold"><i class="bi bi-person-check me-2"></i>Create Account</button>
  </form>
  <hr>
  <p class="text-center text-muted small mb-0">Already have an account? <a href="{{ route('login') }}" class="text-green fw-semibold">Login</a></p>
 </div>
</div>
@endsection
