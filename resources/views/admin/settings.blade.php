@extends('admin.layout')
@section('content')
<h1>Website Settings</h1><form class="card card-body" method="POST" action="{{ route('admin.settings.update') }}">@csrf @method('PUT')@foreach(['site_name'=>'Website Name','phone'=>'Contact Phone','email'=>'Contact Email','address'=>'Address','shipping_fee'=>'Shipping Fee'] as $key=>$label)<label>{{ $label }}</label><input class="form-control mb-3" name="{{ $key }}" value="{{ $settings[$key]??'' }}" {{ $key==='site_name'?'required':'' }}>@endforeach<button class="btn btn-warning">Save Settings</button></form>
@endsection
