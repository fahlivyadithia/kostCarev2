@extends('layouts.app')
@section('title', 'Ubah Layanan')
@section('content')
<div class="mb-4"><a href="{{ route('admin.services.index') }}">← Layanan</a><h1 class="h3 fw-bold mt-2">Ubah Layanan</h1></div><div class="card p-4">@include('partials.alerts')<form method="POST" action="{{ route('admin.services.update',$service) }}">@csrf @method('PUT') @include('admin.services.form')<button class="btn btn-success">Simpan Perubahan</button></form></div>
@endsection
