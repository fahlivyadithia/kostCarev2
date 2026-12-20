@extends('layouts.app')
@section('title', 'Dashboard Petugas')
@section('content')
<div class="mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="kc-section-eyebrow">
                    <i class="bi bi-briefcase-fill"></i>
                    DASHBOARD PETUGAS
                </span>
            </div>
            <h1 class="h3 fw-bold mb-2">Halo, {{ auth()->user()->name }} 👋</h1>
            <p class="text-muted mb-0">Kelola pekerjaan kebersihan Anda dengan efisien.</p>
        </div>
        <a class="btn btn-success d-flex align-items-center gap-2" href="{{ route('cleaner.jobs.index') }}">
            <i class="bi bi-list-check"></i>
            <span>Lihat Semua Pekerjaan</span>
        </a>
    </div>
</div>

{{-- Statistics Cards --}}
<div class="row g-3 g-lg-4 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card p-3 p-lg-4 h-100">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div class="kc-icon-box" style="background: rgba(32, 168, 121, 0.1);">
                    <i class="bi bi-clipboard-check-fill fs-4" style="color: var(--kc-green);"></i>
                </div>
            </div>
            <div>
                <div class="text-muted small mb-1">Total Pekerjaan</div>
                <div class="kc-stat-value">{{ auth()->user()->assignments()->count() }}</div>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-lg-3">
        <div class="card p-3 p-lg-4 h-100">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div class="kc-icon-box" style="background: rgba(255, 193, 7, 0.1);">
                    <i class="bi bi-clock-fill fs-4" style="color: #FFC107;"></i>
                </div>
            </div>
            <div>
                <div class="text-muted small mb-1">Menunggu</div>
                <div class="kc-stat-value">{{ auth()->user()->assignments()->where('status', 'diterima')->count() }}</div>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-lg-3">
        <div class="card p-3 p-lg-4 h-100">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div class="kc-icon-box" style="background: rgba(13, 110, 253, 0.1);">
                    <i class="bi bi-tools fs-4" style="color: #0D6EFD;"></i>
                </div>
            </div>
            <div>
                <div class="text-muted small mb-1">Sedang Dikerjakan</div>
                <div class="kc-stat-value">{{ auth()->user()->assignments()->where('status', 'sedang_dikerjakan')->count() }}</div>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-lg-3">
        <div class="card p-3 p-lg-4 h-100">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div class="kc-icon-box" style="background: rgba(25, 135, 84, 0.1);">
                    <i class="bi bi-check-circle-fill fs-4" style="color: #198754;"></i>
                </div>
            </div>
            <div>
                <div class="text-muted small mb-1">Selesai</div>
                <div class="kc-stat-value">{{ auth()->user()->assignments()->where('status', 'selesai')->count() }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 g-lg-4">
    {{-- Today's Tasks --}}
    <div class="col-lg-8">
        <section class="card p-3 p-lg-4 mb-3 mb-lg-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 fw-bold mb-0">Pekerjaan Hari Ini</h2>
                @php
                    $todayTasks = auth()->user()->assignments()
                        ->with(['order.service', 'order.user'])
                        ->whereHas('order', function($q) {
                            $q->whereDate('order_date', today());
                        })
                        ->get();
                @endphp
                <span class="badge bg-primary">{{ $todayTasks->count() }} Tugas</span>
            </div>
            
            @forelse($todayTasks as $task)
                <div class="border rounded p-3 mb-2">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-2">
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <h6 class="fw-semibold mb-0">{{ $task->order->service->name }}</h6>
                                @if($task->status === 'diterima')
                                    <span class="badge bg-warning text-dark">Siap Dikerjakan</span>
                                @elseif($task->status === 'sedang_dikerjakan')
                                    <span class="badge bg-primary">Dalam Progress</span>
                                @elseif($task->status === 'selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @endif
                            </div>
                            <div class="text-muted small mb-1">
                                <i class="bi bi-person"></i> {{ $task->order->user->name }}
                            </div>
                            <div class="text-muted small mb-1">
                                <i class="bi bi-geo-alt"></i> {{ Str::limit($task->order->address, 50) }}
                            </div>
                            <div class="text-muted small">
                                <i class="bi bi-clock"></i> {{ substr($task->order->order_time, 0, 5) }}
                            </div>
                        </div>
                        <div class="d-flex flex-column gap-2">
                            <a href="{{ route('cleaner.jobs.show', $task) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-arrow-right"></i> Detail
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="bi bi-calendar-check fs-1 text-muted mb-3 d-block"></i>
                    <p class="text-muted mb-0">Tidak ada pekerjaan hari ini.</p>
                </div>
            @endforelse
        </section>

        {{-- Recent Activities --}}
        <section class="card p-3 p-lg-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 fw-bold mb-0">Aktivitas Terbaru</h2>
            </div>
            
            @forelse($myAssignments as $assignment)
                <div class="d-flex gap-3 py-3 border-bottom">
                    <div class="flex-shrink-0">
                        @if($assignment->status === 'selesai')
                            <div class="kc-icon-box" style="background: rgba(25, 135, 84, 0.1); width: 40px; height: 40px;">
                                <i class="bi bi-check-circle-fill" style="color: #198754;"></i>
                            </div>
                        @elseif($assignment->status === 'sedang_dikerjakan')
                            <div class="kc-icon-box" style="background: rgba(13, 110, 253, 0.1); width: 40px; height: 40px;">
                                <i class="bi bi-tools" style="color: #0D6EFD;"></i>
                            </div>
                        @else
                            <div class="kc-icon-box" style="background: rgba(255, 193, 7, 0.1); width: 40px; height: 40px;">
                                <i class="bi bi-clock" style="color: #FFC107;"></i>
                            </div>
                        @endif
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $assignment->order->service->name }}</div>
                        <div class="text-muted small">
                            {{ $assignment->order->order_date->format('d M Y') }} · {{ $assignment->order->address }}
                        </div>
                    </div>
                    <div class="flex-shrink-0">
                        <a href="{{ route('cleaner.jobs.show', $assignment) }}" class="btn btn-sm btn-outline-primary">
                            Kelola
                        </a>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="bi bi-inbox fs-1 text-muted mb-3 d-block"></i>
                    <p class="text-muted mb-0">Belum ada aktivitas.</p>
                </div>
            @endforelse
        </section>
    </div>

    {{-- Quick Actions & Available Jobs --}}
    <div class="col-lg-4">
        {{-- Quick Actions --}}
        <section class="card p-3 p-lg-4 mb-3 mb-lg-4">
            <h2 class="h6 fw-bold mb-3">Aksi Cepat</h2>
            <div class="d-grid gap-2">
                <a href="{{ route('cleaner.jobs.index') }}" class="btn btn-outline-primary d-flex align-items-center justify-content-between">
                    <span><i class="bi bi-list-check me-2"></i>Semua Pekerjaan</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
                <a href="{{ route('cleaner.jobs.index') }}#available" class="btn btn-outline-success d-flex align-items-center justify-content-between">
                    <span><i class="bi bi-plus-circle me-2"></i>Pekerjaan Baru</span>
                    <span class="badge bg-success">{{ $available }}</span>
                </a>
            </div>
        </section>

        {{-- Available Jobs Alert --}}
        @if($available > 0)
        <section class="card p-3 p-lg-4" style="background: linear-gradient(135deg, rgba(32, 168, 121, 0.1) 0%, rgba(32, 168, 121, 0.05) 100%); border: 2px dashed var(--kc-green);">
            <div class="text-center">
                <i class="bi bi-clipboard-check fs-1 mb-3 d-block" style="color: var(--kc-green);"></i>
                <h3 class="h5 fw-bold mb-2">{{ $available }} Pekerjaan Tersedia</h3>
                <p class="text-muted small mb-3">Ada pekerjaan baru yang bisa Anda ambil!</p>
                <a href="{{ route('cleaner.jobs.index') }}#available" class="btn btn-success w-100">
                    <i class="bi bi-eye me-2"></i>Lihat Pekerjaan
                </a>
            </div>
        </section>
        @else
        <section class="card p-3 p-lg-4">
            <div class="text-center">
                <i class="bi bi-check-circle fs-1 text-success mb-3 d-block"></i>
                <h3 class="h6 fw-bold mb-2">Semua Tersinkron</h3>
                <p class="text-muted small mb-0">Tidak ada pekerjaan baru saat ini.</p>
            </div>
        </section>
        @endif
    </div>
</div>
@endsection
