@extends('layouts.app')
@section('title', 'Kelola Layanan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="text-success fw-semibold mb-1">KATALOG</p>
        <h1 class="h3 fw-bold">Layanan Kebersihan</h1>
    </div>
    <a class="btn btn-success" href="{{ route('admin.services.create') }}">+ Tambah Layanan</a>
</div>
@include('partials.alerts')
<div class="card p-3 p-lg-4">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Nama paket</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Durasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($services as $service)
                <tr>
                    <td>
                        <strong>{{ $service->name }}</strong>
                        <div class="small text-muted">{{ Str::limit($service->description, 65) }}</div>
                    </td>
                    <td><span class="badge text-bg-light border">{{ $service->category }}</span></td>
                    <td>{{ $service->formatted_price }}</td>
                    <td>{{ $service->duration }} menit</td>
                    <td>
                        @if($service->status)
                            <span class="badge bg-success bg-opacity-10 text-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary bg-opacity-10 text-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-nowrap">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.services.edit', $service) }}">Edit</a>
                        <form class="d-inline" method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Hapus layanan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted">Belum ada layanan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$services" />
</div>
@endsection
