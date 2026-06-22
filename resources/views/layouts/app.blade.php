<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','AgroConnect')</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{--green:#2d6a4f;--green-light:#52b788;--green-pale:#d8f3dc;--accent:#f4a261;}
body{font-family:'DM Sans',sans-serif;background:#f8faf8;}
.navbar-brand{font-family:'Playfair Display',serif;color:var(--green)!important;font-size:1.45rem;}
.btn-green{background:var(--green);color:#fff;border:none;}
.btn-green:hover{background:#1b4332;color:#fff;}
.btn-accent{background:var(--accent);color:#fff;border:none;}
.btn-accent:hover{background:#e76f51;color:#fff;}
.text-green{color:var(--green)!important;}
.bg-green{background:var(--green)!important;}
.badge-pending{background:#fff3cd;color:#856404;padding:3px 10px;border-radius:20px;font-size:.76rem;display:inline-block;}
.badge-shipped{background:#cce5ff;color:#004085;padding:3px 10px;border-radius:20px;font-size:.76rem;display:inline-block;}
.badge-delivered{background:#d4edda;color:#155724;padding:3px 10px;border-radius:20px;font-size:.76rem;display:inline-block;}
.badge-cancelled{background:#f8d7da;color:#721c24;padding:3px 10px;border-radius:20px;font-size:.76rem;display:inline-block;}
.badge-active{background:#d4edda;color:#155724;padding:3px 10px;border-radius:20px;font-size:.76rem;display:inline-block;}
.badge-banned{background:#f8d7da;color:#721c24;padding:3px 10px;border-radius:20px;font-size:.76rem;display:inline-block;}
.crop-card{border:none;border-radius:14px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.07);transition:transform .2s;}
.crop-card:hover{transform:translateY(-4px);}
.crop-img{height:185px;object-fit:cover;width:100%;}
.crop-placeholder{height:185px;background:var(--green-pale);display:flex;align-items:center;justify-content:center;}
</style>
@yield('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg" style="background:#1b4332">
    <div class="container">
        <a class="navbar-brand text-white fw-bold" href="{{ url('/') }}" style="font-family:'Playfair Display',serif">
            🌾 AgroConnect
        </a>
        @auth
        <div class="ms-auto d-flex align-items-center gap-3">
            @if(auth()->user()->role === 'buyer')
                <a href="{{ route('buyer.dashboard') }}" class="text-white text-decoration-none small">Dashboard</a>
                <a href="{{ route('buyer.browse') }}" class="text-white text-decoration-none small">Browse</a>
                <a href="{{ route('buyer.cart') }}" class="text-white text-decoration-none small">🛒 Cart</a>
                <a href="{{ route('buyer.orders') }}" class="text-white text-decoration-none small">My Orders</a>
            @endif
            <form method="POST" action="{{ route('logout') }}" class="mb-0">
                @csrf
                <button class="btn btn-sm btn-outline-light">Logout</button>
            </form>
        </div>
        @endauth
    </div>
</nav>
<main>
 @if(session('success'))
  <div class="alert alert-success alert-dismissible m-3 mb-0"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
 @endif
 @if(session('error'))
  <div class="alert alert-danger alert-dismissible m-3 mb-0">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
 @endif
 @if($errors->any())
  <div class="alert alert-danger m-3 mb-0"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
 @endif
 @yield('content')
</main>
<footer class="bg-white border-top mt-5 py-3 text-center text-muted small">&copy; {{ date('Y') }} AgroConnect — Connecting Farmers & Buyers</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
