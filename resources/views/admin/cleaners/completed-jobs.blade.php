@extends('layouts.app')
@section('title', 'Pekerjaan Selesai Petugas')
@section('content')
<div class="mb-4">
    <a class="text-decoration-none" href="{{ route('admin.cleaners.index') }}">
        <i class="bi bi-arrow-left me-1"></i>Data Petugas
    </a>
    <p class="text-success fw-semibold mb-1 mt-3">RIWAYAT PEKERJAAN</p>
    <h1 class="h3 fw-bold mb-1">Pekerjaan Selesai</h1>
    <p class="text-muted mb-0">{{ $cleaner->name }} · {{ $cleaner->email }}</p>
</div>

<section class="card p-3 p-lg-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 fw-bold mb-0">Daftar pekerjaan</h2>
        <span class="badge text-bg-success">{{ $assignments->total() }} selesai</span>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Pesanan</th>
                    <th>Layanan</th>
                    <th>Mahasiswa</th>
                    <th>Jadwal</th>
                    <th>Diselesaikan</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($assignments as $assignment)
                    <tr>
                        <td class="fw-semibold">#{{ str_pad($assignment->order_id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $assignment->order->service->name }}</td>
                        <td>{{ $assignment->order->user->name }}</td>
                        <td>
                            {{ $assignment->order->order_date->format('d M Y') }}
                            <div class="small text-muted">{{ substr($assignment->order->order_time, 0, 5) }}</div>
                        </td>
                        <td>{{ $assignment->completed_at?->format('d M Y, H:i') ?? '—' }}</td>
                        <td>
                            <a class="btn btn-sm btn-light border" href="{{ route('admin.orders.show', $assignment->order) }}" aria-label="Lihat pesanan">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">Belum ada pekerjaan yang diselesaikan petugas ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$assignments" />
</section>
@endsection
