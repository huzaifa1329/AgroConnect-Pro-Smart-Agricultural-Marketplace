@extends('layouts.sidebar')
@section('title','My Crops')
@section('sidebar-links')
<a href="{{ route('farmer.dashboard') }}"><i class="bi bi-speedometer2"></i>Dashboard</a>
<a href="{{ route('farmer.crops') }}" class="active"><i class="bi bi-flower2"></i>My Crops</a>
<a href="{{ route('farmer.crops.create') }}"><i class="bi bi-plus-circle"></i>Add Crop</a>
<a href="{{ route('farmer.orders') }}"><i class="bi bi-receipt"></i>Orders</a>
@endsection
@section('content')
<div class="topbar"><h5 class="mb-0 fw-bold">My Crops</h5><a href="{{ route('farmer.crops.create') }}" class="btn btn-green btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Crop</a></div>
<div class="content-area">
 <div class="card"><div class="table-responsive">
  <table class="table mb-0"><thead><tr><th>Img</th><th>Name</th><th>Price</th><th>Qty</th><th>Zone</th><th>Harvest</th><th>Actions</th></tr></thead>
  <tbody>
  @forelse($crops as $c)
  <tr>
   <td>@if($c->image)<img src="{{ asset('storage/'.$c->image) }}" class="crop-img-sm">@else<div style="width:44px;height:44px;background:#d8f3dc;border-radius:7px;display:flex;align-items:center;justify-content:center;"><i class="bi bi-flower2 text-success"></i></div>@endif</td>
   <td class="fw-semibold">{{ $c->name }}</td>
   <td>PKR {{ number_format($c->price,0) }}</td>
   <td>{{ $c->quantity }}</td>
   <td>{{ $c->zone?->name }} — {{ $c->zone?->city }}</td>
   <td>{{ $c->harvest_date ? \Carbon\Carbon::parse($c->harvest_date)->format('d M Y') : '-' }}</td>
   <td class="d-flex gap-1">
    <a href="{{ route('farmer.crops.edit',$c) }}" class="btn btn-sm btn-outline-primary">Edit</a>
    <form method="POST" action="{{ route('farmer.crops.destroy',$c) }}">@csrf @method('DELETE')
     <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this crop?')">Del</button>
    </form>
   </td>
  </tr>
  @empty<tr><td colspan="7" class="text-center py-5 text-muted"><i class="bi bi-flower2 d-block fs-1 mb-2"></i>No crops yet. <a href="{{ route('farmer.crops.create') }}">Add your first crop!</a></td></tr>@endforelse
  </tbody></table>
 </div></div>
</div>
@endsection
