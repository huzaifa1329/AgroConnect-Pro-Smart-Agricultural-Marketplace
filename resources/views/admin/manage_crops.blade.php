@extends('layouts.sidebar')
@section('title','Manage Crops')
@section('sidebar-links')
<a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i>Dashboard</a>
<a href="{{ route('admin.users') }}"><i class="bi bi-people"></i>Users</a>
<a href="{{ route('admin.crops') }}" class="active"><i class="bi bi-flower2"></i>Crops</a>
<a href="{{ route('admin.orders') }}"><i class="bi bi-receipt"></i>Orders</a>
@endsection
@section('content')
<div class="topbar"><h5 class="mb-0 fw-bold">All Crops</h5></div>
<div class="content-area">
 <div class="card mb-3 p-3">
  <form method="GET" class="d-flex gap-2">
   <input type="text" name="search" class="form-control" style="width:250px" placeholder="Search crop or farmer..." value="{{ request('search') }}">
   <button class="btn btn-green">Search</button>
   <a href="{{ route('admin.crops') }}" class="btn btn-outline-secondary">Clear</a>
  </form>
 </div>
 <div class="card"><div class="table-responsive">
  <table class="table mb-0"><thead><tr><th>Img</th><th>Name</th><th>Farmer</th><th>Zone</th><th>Price</th><th>Qty</th><th>Harvest</th><th>Actions</th></tr></thead>
  <tbody>
  @forelse($crops as $c)
  <tr>
   <td>@if($c->image)<img src="{{ asset('storage/'.$c->image) }}" class="crop-img-sm">@else<div style="width:44px;height:44px;background:#d8f3dc;border-radius:7px;display:flex;align-items:center;justify-content:center;"><i class="bi bi-flower2 text-success"></i></div>@endif</td>
   <td class="fw-semibold">{{ $c->name }}</td>
   <td>{{ $c->farmer?->name }}</td>
   <td>{{ $c->zone?->name }} — {{ $c->zone?->city }}</td>
   <td>PKR {{ number_format($c->price,0) }}</td>
   <td>{{ $c->quantity }}</td>
   <td>{{ $c->harvest_date ? \Carbon\Carbon::parse($c->harvest_date)->format('d M Y') : '-' }}</td>
   <td>
    <form method="POST" action="{{ route('admin.crops.destroy',$c) }}">@csrf @method('DELETE')
     <button class="btn btn-sm btn-danger" onclick="return confirm('Delete crop?')">Delete</button>
    </form>
   </td>
  </tr>
  @empty<tr><td colspan="8" class="text-center py-4 text-muted">No crops found</td></tr>@endforelse
  </tbody></table>
 </div></div>
</div>
@endsection
