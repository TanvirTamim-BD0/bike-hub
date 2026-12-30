<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BikeHub Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
    <div class="admin-shell">
        <aside class="sidebar">
            <a class="brand" href="{{ route('admin.dashboard') }}">🏍 BikeHub <small>ADMIN</small></a>
            <a href="{{ route('admin.dashboard') }}" class="nav-link">
			    <i class="fas fa-gauge-high me-2"></i> Dashboard
			</a>

			<a href="{{ route('admin.bikes.index') }}" class="nav-link">
			    <i class="fas fa-motorcycle me-2"></i> Manage Bikes
			</a>

			<a href="{{ route('admin.categories.index') }}" class="nav-link">
			    <i class="fas fa-layer-group me-2"></i> Categories
			</a>

			<a href="{{ route('admin.brands.index') }}" class="nav-link">
			    <i class="fas fa-tags me-2"></i> Brands
			</a>

			<a href="{{ route('admin.sliders.index') }}" class="nav-link">
			    <i class="fas fa-images me-2"></i> Sliders
			</a>

			<a href="{{ route('admin.orders.index') }}" class="nav-link">
			    <i class="fas fa-shopping-cart me-2"></i> Orders
			</a>

			<a href="{{ route('admin.settings.edit') }}" class="nav-link">
			    <i class="fas fa-gear me-2"></i> Settings
			</a>
            <a href="{{ route('home') }}">View Website ↗</a>
        </aside>

        <main class="admin-main">
            <header class="admin-top">
                <span>Marketplace Control Center</span>
                <span>
                    {{ auth()->user()->name ?? 'Admin' }}
                    <a href="{{ route('home') }}" class="ms-3">Storefront</a>
                </span>
            </header>

            <div class="p-4">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>