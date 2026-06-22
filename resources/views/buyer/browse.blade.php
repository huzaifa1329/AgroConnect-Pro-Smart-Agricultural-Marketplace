@extends('layouts.app')
@section('title','Browse Crops - AgroConnect')
@section('content')
<div class="container py-4">
 <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <h3 class="fw-bold mb-0"><i class="bi bi-search me-2" style="color:#2d6a4f"></i>Browse Crops</h3>
  <div class="d-flex gap-2 flex-wrap">
   <select id="zoneFilter" class="form-select form-select-sm" style="width:160px">
    <option value="">All Zones</option>
    @foreach($zones as $z)<option value="{{ $z->id }}">{{ $z->name }} — {{ $z->city }}</option>@endforeach
   </select>
   <select id="sortFilter" class="form-select form-select-sm" style="width:160px">
    <option value="">Latest First</option>
    <option value="price_low">Price: Low→High</option>
    <option value="price_high">Price: High→Low</option>
   </select>
   <input type="text" id="searchInput" class="form-control form-control-sm" style="width:200px" placeholder="Search crops...">
  </div>
 </div>
 <div id="cropGrid" class="row g-3">
  <div class="col-12 text-center py-5"><div class="spinner-border text-success"></div><p class="mt-2 text-muted">Loading crops...</p></div>
 </div>
 <div id="emptyMsg" class="text-center py-5 d-none">
  <i class="bi bi-flower2 fs-1 text-muted d-block mb-2"></i>
  <h5 class="text-muted">No crops found</h5>
  <p class="text-muted">Try adjusting your filters.</p>
 </div>
</div>
@endsection
@section('scripts')
<script>
const grid = document.getElementById('cropGrid');
const empty = document.getElementById('emptyMsg');
let timer;

function fetchCrops() {
 const q = document.getElementById('searchInput').value;
 const zone = document.getElementById('zoneFilter').value;
 const sort = document.getElementById('sortFilter').value;
 fetch(`{{ route('buyer.browse.search') }}?search=${encodeURIComponent(q)}&zone=${zone}&sort=${sort}`, {
  headers:{'X-Requested-With':'XMLHttpRequest'}
 })
 .then(r => r.json())
 .then(crops => {
  if (!crops.length) { grid.innerHTML=''; empty.classList.remove('d-none'); return; }
  empty.classList.add('d-none');
  grid.innerHTML = crops.map(c => `
   <div class="col-sm-6 col-md-4 col-lg-3">
    <div class="card crop-card h-100">
     ${c.image ? `<img src="/storage/${c.image}" class="crop-img">` : `<div class="crop-placeholder"><i class="bi bi-flower2 fs-1 text-success"></i></div>`}
     <div class="card-body d-flex flex-column gap-1">
      <small class="text-muted">${c.zone ? c.zone.name+' — '+c.zone.city : 'No zone'}</small>
      <div class="fw-semibold">${c.name}</div>
      <small class="text-muted">${c.farmer ? 'by '+c.farmer.name : ''}</small>
      ${c.description ? `<small class="text-muted">${c.description.substring(0,60)}...</small>` : ''}
      <div class="d-flex justify-content-between align-items-center mt-auto pt-2">
       <span class="fw-bold" style="color:#2d6a4f">PKR ${Number(c.price).toLocaleString()}</span>
       <span class="text-muted small">${c.quantity} kg</span>
      </div>
      <button class="btn btn-green btn-sm mt-1" onclick="addToCart(${c.id})"><i class="bi bi-cart-plus me-1"></i>Add to Cart</button>
     </div>
    </div>
   </div>`).join('');
 });
}

function addToCart(cropId) {
 fetch('{{ route("buyer.cart.add") }}', {
  method:'POST',
  headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}','X-Requested-With':'XMLHttpRequest'},
  body: JSON.stringify({crop_id: cropId, quantity: 1})
 })
 .then(r => r.json())
 .then(d => {
  if(d.success) { alert('Added to cart! Cart total: '+d.cart_count+' items.'); }
  else { alert(d.message || 'Could not add to cart.'); }
 });
}

['searchInput','zoneFilter','sortFilter'].forEach(id => {
 document.getElementById(id).addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(fetchCrops, 300); });
});
fetchCrops();
</script>
@endsection
