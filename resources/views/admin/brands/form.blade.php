@extends('admin.layout')
@section('content')
<h1>{{ isset($brand)?'Edit Brand':'Add Brand' }}</h1><form class="card card-body" method="POST" action="{{ isset($brand)?route('admin.brands.update',$brand):route('admin.brands.store') }}">@csrf @if(isset($brand))@method('PUT')@endif<label>Name</label><input class="form-control mb-3" name="name" value="{{ old('name',$brand->name??'') }}" required><label>Status</label><select class="form-select mb-3" name="status"><option value="1">Active</option><option value="0" @selected(isset($brand)&&!$brand->status)>Hidden</option></select><button class="btn btn-warning">Save</button></form>
@endsection
