@extends('layouts.store')
@section('content')
<div class="container py-5" style="max-width:520px"><div class="card card-body p-4"><h1>Welcome Back</h1><p class="text-muted">Login to buy your next bike.</p><form method="POST" action="{{ route('login') }}">@csrf<label>Email</label><input class="form-control mb-3" type="email" name="email" value="{{ old('email') }}" required><label>Password</label><input class="form-control mb-3" type="password" name="password" required><div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember"><label class="form-check-label">Remember me</label></div><button class="btn btn-warning w-100">Login</button></form><p class="mt-3 mb-0">New customer? <a href="{{ route('register') }}">Create account</a></p></div></div>
@endsection
