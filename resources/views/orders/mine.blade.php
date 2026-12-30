@extends('layouts.store')
@section('content')
<div class="container py-5"><h1>My Orders</h1>@forelse($orders as $order)<div class="card mb-3"><div class="card-body"><div class="d-flex justify-content-between"><strong>{{ $order->order_number }}</strong><span class="badge bg-secondary">{{ ucfirst($order->status) }}</span></div><p class="text-muted">{{ $order->created_at->format('d M Y') }} • ৳{{ number_format($order->total) }}</p>@foreach($order->items as $item)<div>{{ $item->bike_title }}</div>@endforeach</div></div>@empty<p>You haven't placed any orders yet.</p>@endforelse{{ $orders->links() }}</div>
@endsection
