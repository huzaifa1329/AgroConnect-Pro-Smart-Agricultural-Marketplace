<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','AgroConnect')</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{--green:#2d6a4f;--green-light:#52b788;--green-pale:#d8f3dc;--accent:#f4a261;--sidebar:#1b4332;}
*{box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:#f0f4f0;display:flex;min-height:100vh;margin:0;}
.sidebar{width:230px;min-height:100vh;background:var(--sidebar);position:fixed;top:0;left:0;display:flex;flex-direction:column;z-index:100;}
.sidebar-brand{padding:1.2rem 1.4rem;font-family:'Playfair Display',serif;font-size:1.25rem;color:#fff;text-decoration:none;border-bottom:1px solid rgba(255,255,255,.1);display:block;}
.sidebar-nav a{display:flex;align-items:center;gap:9px;padding:.65rem 1.4rem;color:rgba(255,255,255,.75);text-decoration:none;font-size:.88rem;transition:all .18s;}
.sidebar-nav a:hover,.sidebar-nav a.active{background:rgba(255,255,255,.12);color:#fff;}
.sidebar-nav a i{width:18px;font-size:.95rem;}
.main-content{margin-left:230px;flex:1;display:flex;flex-direction:column;min-height:100vh;}
.topbar{background:#fff;padding:.9rem 1.5rem;border-bottom:1px solid #e2e8e2;display:flex;justify-content:space-between;align-items:center;}
.stat-card{background:#fff;border-radius:12px;padding:1.1rem;display:flex;align-items:center;gap:1rem;box-shadow:0 1px 5px rgba(0,0,0,.06);}
.stat-icon{width:46px;height:46px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;}
.si-green{background:#d8f3dc;color:#2d6a4f;}
.si-blue{background:#e8f4fd;color:#2980b9;}
.si-orange{background:#fef3e2;color:#e67e22;}
.si-red{background:#fdf2f2;color:#e74c3c;}
.stat-value{font-size:1.45rem;font-weight:700;}
.stat-label{font-size:.75rem;color:#6c757d;text-transform:uppercase;letter-spacing:.05em;}
.content-area{padding:1.4rem;}
.table th{font-size:.76rem;text-transform:uppercase;letter-spacing:.05em;color:#6c757d;font-weight:600;}
.badge-pending{background:#fff3cd;color:#856404;padding:3px 10px;border-radius:20px;font-size:.75rem;display:inline-block;}
.badge-shipped{background:#cce5ff;color:#004085;padding:3px 10px;border-radius:20px;font-size:.75rem;display:inline-block;}
.badge-delivered{background:#d4edda;color:#155724;padding:3px 10px;border-radius:20px;font-size:.75rem;display:inline-block;}
.badge-cancelled{background:#f8d7da;color:#721c24;padding:3px 10px;border-radius:20px;font-size:.75rem;display:inline-block;}
.badge-active{background:#d4edda;color:#155724;padding:3px 10px;border-radius:20px;font-size:.75rem;display:inline-block;}
.badge-banned{background:#f8d7da;color:#721c24;padding:3px 10px;border-radius:20px;font-size:.75rem;display:inline-block;}
.crop-img-sm{width:44px;height:44px;object-fit:cover;border-radius:7px;}
.btn-green{background:var(--green);color:#fff;border:none;transition:all .2s;}
.btn-green:hover{background:#1b4332;color:#fff;transform:translateY(-1px);}
.btn-green:active{transform:translateY(1px);}
.form-control:focus, .form-select:focus {
    border-color: var(--green-light) !important;
    box-shadow: 0 0 0 0.25rem rgba(82, 183, 136, 0.25) !important;
}
</style>
@yield('styles')
</head>
<body>
<nav class="sidebar">
 <a class="sidebar-brand" href="/"><i class="bi bi-flower1 me-2"></i>AgroConnect</a>
 <div class="sidebar-nav flex-grow-1 py-2">
  @yield('sidebar-links')
 </div>
 
 <div class="mt-auto p-3 border-top border-secondary">
    <div class="text-white-50 small mb-2">{{ auth()->user()->name }}</div>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-sm btn-outline-light w-100">
            <i class="bi bi-box-arrow-right me-1"></i>Logout
        </button>
    </form>
</div>
</nav>
<div class="main-content">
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
 <footer class="bg-white border-top py-3 text-center text-muted small mt-auto">&copy; {{ date('Y') }} AgroConnect — Connecting Farmers & Buyers</footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
