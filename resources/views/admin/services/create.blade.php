@extends('layouts.app')
@section('title', 'Tambah Layanan')
@section('content')
<div class="mb-4"><a class="text-decoration-none" href="{{ route('admin.services.index') }}"><i class="bi bi-arrow-left me-1"></i>Katalog Layanan</a><h1 class="h3 fw-bold mt-2">Tambah Layanan</h1></div><div class="card p-4">@include('partials.alerts')<form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data">@csrf @include('admin.services.form')<div class="d-flex gap-2 mt-4"><button class="btn btn-success">Simpan Layanan</button><a class="btn btn-light border" href="{{ route('admin.services.index') }}">Batal</a></div></form></div>
@endsection
