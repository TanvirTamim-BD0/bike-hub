@extends('admin.layout')
@section('content')
<h1>{{ isset($category)?'Edit Category':'Add Category' }}</h1><form class="card card-body" method="POST" action="{{ isset($category)?route('admin.categories.update',$category):route('admin.categories.store') }}">@csrf @if(isset($category))@method('PUT')@endif<label>Name</label><input class="form-control mb-3" name="name" value="{{ old('name',$category->name??'') }}" required><label>Status</label><select class="form-select mb-3" name="status"><option value="1">Active</option><option value="0" @selected(isset($category)&&!$category->status)>Hidden</option></select><button class="btn btn-warning">Save</button></form>
@endsection
