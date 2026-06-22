@extends('layouts.sidebar')
@section('title','Edit Crop')
@section('sidebar-links')
<a href="{{ route('farmer.dashboard') }}"><i class="bi bi-speedometer2"></i>Dashboard</a>
<a href="{{ route('farmer.crops') }}" class="active"><i class="bi bi-flower2"></i>My Crops</a>
<a href="{{ route('farmer.crops.create') }}"><i class="bi bi-plus-circle"></i>Add Crop</a>
<a href="{{ route('farmer.orders') }}"><i class="bi bi-receipt"></i>Orders</a>
@endsection
@section('content')
<div class="topbar"><h5 class="mb-0 fw-bold">Edit Crop</h5><a href="{{ route('farmer.crops') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a></div>
<div class="content-area"><div class="card p-4" style="max-width:650px">
 <form method="POST" action="{{ route('farmer.crops.update',$crop) }}" enctype="multipart/form-data">
  @csrf @method('PUT')
  <div class="row g-3 mb-3">
   <div class="col-sm-8">
    <label class="form-label fw-semibold">Crop Name</label>
    <input type="text" name="name" class="form-control" value="{{ old('name',$crop->name) }}" required>
   </div>
   <div class="col-sm-4">
    <label class="form-label fw-semibold">Delivery Zone</label>
    <select name="zone_id" class="form-select">
     <option value="">No zone</option>
     @foreach($zones as $z)<option value="{{ $z->id }}" {{ old('zone_id',$crop->zone_id)==$z->id?'selected':'' }}>{{ $z->name }} — {{ $z->city }}</option>@endforeach
    </select>
   </div>
  </div>
  <div class="mb-3">
   <label class="form-label fw-semibold">Description</label>
   <textarea name="description" class="form-control" rows="3">{{ old('description',$crop->description) }}</textarea>
  </div>
  <div class="row g-3 mb-3">
   <div class="col-sm-4">
    <label class="form-label fw-semibold">Price (PKR/kg)</label>
    <input type="number" name="price" class="form-control" min="1" step="0.01" value="{{ old('price',$crop->price) }}" required>
   </div>
   <div class="col-sm-4">
    <label class="form-label fw-semibold">Quantity (kg)</label>
    <input type="number" name="quantity" class="form-control" min="1" value="{{ old('quantity',$crop->quantity) }}" required>
   </div>
   <div class="col-sm-4">
    <label class="form-label fw-semibold">Harvest Date</label>
    <input type="date" name="harvest_date" class="form-control" value="{{ old('harvest_date',$crop->harvest_date) }}">
   </div>
  </div>
  <div class="mb-4">
   <label class="form-label fw-semibold">Crop Image</label>
   @if($crop->image)<div class="mb-2"><img src="{{ asset('storage/'.$crop->image) }}" style="max-height:110px;border-radius:8px"></div>@endif
   <input type="file" name="image" class="form-control" accept="image/*">
   <small class="text-muted">Leave empty to keep current image</small>
  </div>
  <div class="d-flex gap-2">
   <button type="submit" class="btn btn-green px-4">Save Changes</button>
   <a href="{{ route('farmer.crops') }}" class="btn btn-outline-secondary">Cancel</a>
  </div>
 </form>
</div></div>
@endsection
