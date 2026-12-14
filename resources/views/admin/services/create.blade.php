@extends('layouts.app')
@section('title', 'Tambah Layanan')
@section('content')
<div class="mb-4"><a href="{{ route('admin.services.index') }}">← Layanan</a><h1 class="h3 fw-bold mt-2">Tambah Layanan</h1></div><div class="card p-4">@include('partials.alerts')<form method="POST" action="{{ route('admin.services.store') }}">@csrf @include('admin.services.form')<button class="btn btn-success">Simpan Layanan</button></form></div>
@endsection
