@extends('layouts.app')
@section('title', 'Pekerjaan Cleaner')
@section('content')
<div class="mb-4">
    <div class="d-flex align-items-center gap-2 mb-2">
        <span class="kc-section-eyebrow">
            <i class="bi bi-briefcase-fill"></i>
            MANAJEMEN PEKERJAAN
        </span>
    </div>
    <h1 class="h3 fw-bold mb-2">Pekerjaan Kebersihan</h1>
    <p class="text-muted mb-0">Kelola pekerjaan tersedia dan tugas yang sudah Anda terima.</p>
</div>

@include('partials.alerts')

{{-- Available Jobs Section --}}
<section class="card p-3 p-lg-4 mb-4" id="available">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 fw-bold mb-0 d-flex align-items-center gap-2">
            <i class="bi bi-clipboard2-check text-success"></i>
            Pekerjaan Tersedia
        </h2>
        <span class="badge bg-success">{{ $availableOrders->total() }} Pekerjaan</span>
    </div>
    
    @forelse($availableOrders as $order)
        <div class="card mb-3 border hover-shadow" style="transition: all 0.3s ease;">
            <div class="card-body p-3 p-lg-4">
                <div class="row g-3 align-items-center">
                    <div class="col-lg-8">
                        <div class="d-flex flex-column gap-2">
                            <div class="d-flex align-items-start justify-content-between gap-3">
                                <h5 class="fw-bold mb-0">{{ $order->service->name }}</h5>
                                <span class="badge bg-success-soft text-success">Tersedia</span>
                            </div>
                            
                            <div class="d-flex flex-wrap gap-3 text-muted small">
                                <div class="d-flex align-items-center gap-1">
                                    <i class="bi bi-person-fill"></i>
                                    <span>{{ $order->user->name }}</span>
                                </div>
                                <div class="d-flex align-items-center gap-1">
                                    <i class="bi bi-calendar3"></i>
                                    <span>{{ $order->order_date->format('d M Y') }}</span>
                                </div>
                                <div class="d-flex align-items-center gap-1">
                                    <i class="bi bi-clock"></i>
                                    <span>{{ substr($order->order_time, 0, 5) }}</span>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi bi-geo-alt-fill text-primary flex-shrink-0" style="margin-top: 2px;"></i>
                                <span class="text-muted small">{{ $order->address }}</span>
                            </div>
                            
                            @if($order->notes)
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi bi-chat-left-text-fill text-muted flex-shrink-0" style="margin-top: 2px;"></i>
                                <span class="text-muted small fst-italic">{{ Str::limit($order->notes, 80) }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="d-flex flex-column gap-2">
                            <form method="POST" action="{{ route('cleaner.jobs.accept', $order) }}" class="w-100">
                                @csrf
                                <button type="submit" class="btn btn-success w-100 d-flex align-items-center justify-content-center gap-2">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>Ambil Pekerjaan</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-5">
            <i class="bi bi-inbox fs-1 text-muted mb-3 d-block"></i>
            <p class="text-muted mb-2 fw-semibold">Tidak Ada Pekerjaan Tersedia</p>
            <p class="text-muted small mb-0">Pekerjaan baru akan muncul di sini ketika tersedia.</p>
        </div>
    @endforelse
    
    @if($availableOrders->hasPages())
        <div class="mt-4">
            {{ $availableOrders->links() }}
        </div>
    @endif
</section>

{{-- My Jobs Section --}}
<section class="card p-3 p-lg-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 fw-bold mb-0 d-flex align-items-center gap-2">
            <i class="bi bi-list-check text-primary"></i>
            Tugas Saya
        </h2>
        <span class="badge bg-primary">{{ $assignments->total() }} Tugas</span>
    </div>
    
    @forelse($assignments as $assignment)
        <div class="card mb-3 border">
            <div class="card-body p-3 p-lg-4">
                <div class="row g-3 align-items-center">
                    <div class="col-lg-8">
                        <div class="d-flex flex-column gap-2">
                            <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap">
                                <h5 class="fw-bold mb-0">{{ $assignment->order->service->name }}</h5>
                                @if($assignment->status === 'diterima')
                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-clock-fill me-1"></i>Siap Dikerjakan
                                    </span>
                                @elseif($assignment->status === 'sedang_dikerjakan')
                                    <span class="badge bg-primary">
                                        <i class="bi bi-tools me-1"></i>Dalam Progress
                                    </span>
                                @elseif($assignment->status === 'selesai')
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle-fill me-1"></i>Selesai
                                    </span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($assignment->status) }}</span>
                                @endif
                            </div>
                            
                            <div class="d-flex flex-wrap gap-3 text-muted small">
                                <div class="d-flex align-items-center gap-1">
                                    <i class="bi bi-person-fill"></i>
                                    <span>{{ $assignment->order->user->name }}</span>
                                </div>
                                <div class="d-flex align-items-center gap-1">
                                    <i class="bi bi-calendar3"></i>
                                    <span>{{ $assignment->order->order_date->format('d M Y') }}</span>
                                </div>
                                <div class="d-flex align-items-center gap-1">
                                    <i class="bi bi-clock"></i>
                                    <span>{{ substr($assignment->order->order_time, 0, 5) }}</span>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi bi-geo-alt-fill text-primary flex-shrink-0" style="margin-top: 2px;"></i>
                                <span class="text-muted small">{{ Str::limit($assignment->order->address, 100) }}</span>
                            </div>
                            
                            @if($assignment->accepted_at)
                            <div class="text-muted small">
                                <i class="bi bi-info-circle me-1"></i>
                                Diterima: {{ $assignment->accepted_at->format('d M Y, H:i') }}
                            </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="d-grid gap-2">
                            <a href="{{ route('cleaner.jobs.show', $assignment) }}" class="btn btn-outline-primary d-flex align-items-center justify-content-center gap-2">
                                <i class="bi bi-arrow-right-circle"></i>
                                <span>Detail & Update</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-5">
            <i class="bi bi-clipboard-x fs-1 text-muted mb-3 d-block"></i>
            <p class="text-muted mb-2 fw-semibold">Belum Ada Tugas</p>
            <p class="text-muted small mb-3">Ambil pekerjaan tersedia di atas untuk memulai.</p>
            <a href="#available" class="btn btn-success">
                <i class="bi bi-arrow-up-circle me-2"></i>Lihat Pekerjaan Tersedia
            </a>
        </div>
    @endforelse
    
    @if($assignments->hasPages())
        <div class="mt-4">
            {{ $assignments->links() }}
        </div>
    @endif
</section>
@endsection

@push('styles')
<style>
.hover-shadow {
    transition: all 0.3s ease;
}
.hover-shadow:hover {
    box-shadow: 0 10px 30px rgba(20, 45, 70, 0.1);
    transform: translateY(-2px);
}
.bg-success-soft {
    background-color: rgba(32, 168, 121, 0.1);
}
</style>
@endpush
