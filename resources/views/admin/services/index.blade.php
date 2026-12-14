@extends('layouts.app')
@section('title', 'Manajemen Katalog Layanan')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4"><div><p class="text-success fw-semibold mb-1">KATALOG KOSTCARE</p><h1 class="h3 fw-bold mb-1">Manajemen Katalog Layanan</h1><p class="text-muted mb-0">Kelola layanan kebersihan, harga, kategori, dan ketersediaan layanan KostCare.</p></div><a class="btn btn-success px-3" href="{{ route('admin.services.create') }}"><i class="bi bi-plus-lg me-1"></i>Tambah Layanan</a></div>
@include('partials.alerts')
<form class="card p-3 mb-4" method="GET">
<div class="row g-2">
<div class="col-md-4"><div class="input-group"><span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span><input class="form-control border-start-0" name="search" value="{{ request('search') }}" placeholder="Cari nama layanan"></div></div>
<div class="col-md-3"><select name="category" class="form-select"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>@endforeach</select></div>
<div class="col-md-2"><select name="status" class="form-select"><option value="">Semua status</option><option value="active" @selected(request('status')==='active')>Aktif</option><option value="inactive" @selected(request('status')==='inactive')>Nonaktif</option></select></div>
<div class="col-md-2"><select name="sort" class="form-select"><option value="">Urutan terbaru</option><option value="price_asc" @selected(request('sort')==='price_asc')>Harga terendah</option><option value="price_desc" @selected(request('sort')==='price_desc')>Harga tertinggi</option></select></div>
<div class="col-md-1"><button class="btn btn-light border w-100" title="Filter"><i class="bi bi-funnel"></i></button></div>
</div></form>
<div class="row g-4">
@forelse($services as $service)
<div class="col-md-6 col-xl-4"><article class="kc-service-card card h-100 overflow-hidden"><div class="kc-service-thumb position-relative"><img class="kc-service-img w-100 h-100 object-fit-cover" src="{{ $service->image_url }}" alt="{{ $service->name }}"><span class="position-absolute top-0 end-0 m-3 badge {{ $service->status ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $service->status ? 'Aktif' : 'Nonaktif' }}</span></div><div class="p-3 d-flex flex-column flex-grow-1"><div class="d-flex justify-content-between align-items-center mb-2"><span class="badge text-bg-light border">{{ $service->category }}</span><span class="kc-duration-pill"><i class="bi bi-clock me-1"></i>{{ $service->duration }} menit</span></div><h2 class="kc-card-title">{{ $service->name }}</h2><p class="small text-muted mb-3">{{ Str::limit($service->description, 92) }}</p><div class="d-flex justify-content-between align-items-center mt-auto"><strong class="text-success">{{ $service->formatted_price }}</strong><div class="d-flex gap-1"><a class="btn btn-sm btn-light border" title="Detail" href="{{ route('admin.services.show',$service) }}"><i class="bi bi-eye"></i></a><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.services.edit',$service) }}"><i class="bi bi-pencil"></i></a><form method="POST" action="{{ route('admin.services.destroy',$service) }}" onsubmit="return confirm('Hapus layanan {{ addslashes($service->name) }}?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></div></div></div></article></div>
@empty
<div class="col-12"><div class="card text-center py-5"><i class="bi bi-box-seam fs-1 text-muted d-block mb-2"></i><h2 class="h6">Tidak ada layanan ditemukan</h2><p class="text-muted mb-0">Ubah filter pencarian atau tambahkan layanan baru.</p></div></div>
@endforelse
</div>
<div class="mt-4"><x-pagination :paginator="$services" /></div>
@endsection
