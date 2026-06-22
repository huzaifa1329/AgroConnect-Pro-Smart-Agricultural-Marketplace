@extends('layouts.sidebar')
@section('title','Manage Orders')
@section('sidebar-links')
<a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i>Dashboard</a>
<a href="{{ route('admin.users') }}"><i class="bi bi-people"></i>Users</a>
<a href="{{ route('admin.crops') }}"><i class="bi bi-flower2"></i>Crops</a>
<a href="{{ route('admin.orders') }}" class="active"><i class="bi bi-receipt"></i>Orders</a>
@endsection
@section('content')
<div class="topbar"><h5 class="mb-0 fw-bold">All Orders</h5></div>
<div class="content-area">
 <div class="d-flex gap-2 mb-3 flex-wrap">
  @foreach(['','pending','shipped','delivered','cancelled'] as $st)
  <a href="{{ route('admin.orders') }}{{ $st ? '?status='.$st : '' }}" class="btn btn-sm {{ request('status')===$st && $st ? 'btn-dark' : 'btn-outline-secondary' }}">
   {{ $st ? ucfirst($st) : 'All' }} @if($st && isset($counts[$st])) ({{ $counts[$st] }}) @endif
  </a>
  @endforeach
 </div>
 <div class="card"><div class="table-responsive">
  <table class="table mb-0"><thead><tr><th>#</th><th>Buyer</th><th>Zone</th><th>Amount</th><th>Status</th><th>Date</th><th>Update</th></tr></thead>
  <tbody>
  @forelse($orders as $o)
  <tr>
   <td>#{{ $o->id }}</td>
   <td>{{ $o->buyer?->name }}</td>
   <td>{{ $o->zone?->name }} — {{ $o->zone?->city }}</td>
   <td>PKR {{ number_format($o->total_amount,0) }}</td>
   <td><span class="badge-{{ $o->status }}">{{ ucfirst($o->status) }}</span></td>
   <td>{{ $o->created_at->format('d M Y') }}</td>
   <td>
    <form method="POST" action="{{ route('admin.orders.update',$o) }}" class="d-flex gap-1">@csrf @method('PUT')
     <select name="status" class="form-select form-select-sm" style="width:130px">
      @foreach(['pending','shipped','delivered','cancelled'] as $st)
      <option value="{{ $st }}" {{ $o->status===$st?'selected':'' }}>{{ ucfirst($st) }}</option>
      @endforeach
     </select>
     <button class="btn btn-sm btn-green">Save</button>
    </form>
   </td>
  </tr>
  @empty<tr><td colspan="7" class="text-center py-4 text-muted">No orders</td></tr>@endforelse
  </tbody></table>
 </div></div>
</div>
@endsection
