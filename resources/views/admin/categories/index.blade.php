@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between mb-4"><h1>Categories</h1><a class="btn btn-warning" href="{{ route('admin.categories.create') }}">+ Add Category</a></div><div class="card table-responsive"><table class="table"><tr><th>Name</th><th>Status</th><th>Actions</th></tr>@foreach($categories as $c)<tr><td>{{ $c->name }}</td><td>{{ $c->status?'Active':'Hidden' }}</td><td><a href="{{ route('admin.categories.edit',$c) }}">Edit</a><form class="d-inline" method="POST" action="{{ route('admin.categories.destroy',$c) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-link text-danger">Delete</button></form></td></tr>@endforeach</table></div>{{ $categories->links() }}
@endsection
