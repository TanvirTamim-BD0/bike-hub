@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between mb-4"><h1>Brands</h1><a class="btn btn-warning" href="{{ route('admin.brands.create') }}">+ Add Brand</a></div><div class="card table-responsive"><table class="table"><tr><th>Name</th><th>Status</th><th>Actions</th></tr>@foreach($brands as $b)<tr><td>{{ $b->name }}</td><td>{{ $b->status?'Active':'Hidden' }}</td><td><a href="{{ route('admin.brands.edit',$b) }}">Edit</a><form class="d-inline" method="POST" action="{{ route('admin.brands.destroy',$b) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-link text-danger">Delete</button></form></td></tr>@endforeach</table></div>{{ $brands->links() }}
@endsection
