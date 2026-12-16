@extends('layouts.app')
@section('title', 'Detail Pekerjaan')
@section('content')
<div class="mb-4">
    <a href="{{ route('cleaner.jobs.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pekerjaan
    </a>
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="kc-section-eyebrow">
                    <i class="bi bi-clipboard-data-fill"></i>
                    DETAIL PEKERJAAN
                </span>
                @if($assignment->status === 'diterima')
                    <span class="badge bg-warning text-dark">Siap Dikerjakan</span>
                @elseif($assignment->status === 'sedang_dikerjakan')
                    <span class="badge bg-primary">Dalam Progress</span>
                @elseif($assignment->status === 'selesai')
                    <span class="badge bg-success">Selesai</span>
                @endif
            </div>
            <h1 class="h3 fw-bold mb-2">{{ $assignment->order->service->name }}</h1>
            <p class="text-muted mb-0">ID Pekerjaan: #{{ $assignment->id }}</p>
        </div>
    </div>
</div>

@include('partials.alerts')

{{-- Status Progress Bar --}}
<div class="card p-3 p-lg-4 mb-4">
    <h6 class="fw-bold mb-3">Progress Pekerjaan</h6>
    <div class="d-flex justify-content-between align-items-center position-relative">
        <div class="position-absolute w-100" style="height: 2px; background: #E5ECF2; top: 50%; transform: translateY(-50%); z-index: 0;"></div>
        <div class="position-absolute" style="height: 2px; background: var(--kc-green); top: 50%; transform: translateY(-50%); z-index: 0; 
            width: {{ $assignment->status === 'diterima' ? '0%' : ($assignment->status === 'sedang_dikerjakan' ? '50%' : '100%') }};"></div>
        
        <div class="text-center position-relative" style="z-index: 1;">
            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" 
                 style="width: 40px; height: 40px; background: var(--kc-green); color: white;">
                <i class="bi bi-check-lg"></i>
            </div>
            <div class="small fw-semibold">Diterima</div>
        </div>
        
        <div class="text-center position-relative" style="z-index: 1;">
            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" 
                 style="width: 40px; height: 40px; 
                 background: {{ in_array($assignment->status, ['sedang_dikerjakan', 'selesai']) ? 'var(--kc-green)' : '#E5ECF2' }}; 
                 color: {{ in_array($assignment->status, ['sedang_dikerjakan', 'selesai']) ? 'white' : 'var(--kc-muted)' }};">
                <i class="bi bi-tools"></i>
            </div>
            <div class="small fw-semibold">Dikerjakan</div>
        </div>
        
        <div class="text-center position-relative" style="z-index: 1;">
            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" 
                 style="width: 40px; height: 40px; 
                 background: {{ $assignment->status === 'selesai' ? 'var(--kc-green)' : '#E5ECF2' }}; 
                 color: {{ $assignment->status === 'selesai' ? 'white' : 'var(--kc-muted)' }};">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <div class="small fw-semibold">Selesai</div>
        </div>
    </div>
</div>

<div class="row g-3 g-lg-4">
    {{-- Job Information --}}
    <div class="col-lg-6">
        <section class="card p-3 p-lg-4 h-100">
            <h2 class="h6 fw-bold mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-info-circle-fill text-primary"></i>
                Informasi Pekerjaan
            </h2>
            
            <div class="mb-3 pb-3 border-bottom">
                <div class="text-muted small mb-1">Layanan</div>
                <div class="fw-semibold">{{ $assignment->order->service->name }}</div>
            </div>
            
            <div class="mb-3 pb-3 border-bottom">
                <div class="text-muted small mb-1">Jadwal Pengerjaan</div>
                <div class="fw-semibold">
                    <i class="bi bi-calendar3 text-primary me-1"></i>
                    {{ $assignment->order->order_date->format('d M Y') }}
                </div>
                <div class="fw-semibold mt-1">
                    <i class="bi bi-clock text-primary me-1"></i>
                    {{ substr($assignment->order->order_time, 0, 5) }} WIB
                </div>
            </div>
            
            <div class="mb-3 pb-3 border-bottom">
                <div class="text-muted small mb-1">Status Pekerjaan</div>
                @if($assignment->status === 'diterima')
                    <span class="badge bg-warning text-dark">Siap Dikerjakan</span>
                @elseif($assignment->status === 'sedang_dikerjakan')
                    <span class="badge bg-primary">Dalam Progress</span>
                @elseif($assignment->status === 'selesai')
                    <span class="badge bg-success">Selesai</span>
                @endif
            </div>
            
            @if($assignment->accepted_at)
            <div class="mb-3 pb-3 border-bottom">
                <div class="text-muted small mb-1">Waktu Diterima</div>
                <div class="fw-semibold">{{ $assignment->accepted_at->format('d M Y, H:i') }}</div>
            </div>
            @endif
            
            @if($assignment->started_at)
            <div class="mb-3 pb-3 border-bottom">
                <div class="text-muted small mb-1">Waktu Mulai</div>
                <div class="fw-semibold">{{ $assignment->started_at->format('d M Y, H:i') }}</div>
            </div>
            @endif
            
            @if($assignment->completed_at)
            <div class="mb-3 pb-3 border-bottom">
                <div class="text-muted small mb-1">Waktu Selesai</div>
                <div class="fw-semibold">{{ $assignment->completed_at->format('d M Y, H:i') }}</div>
            </div>
            @endif
        </section>
    </div>
    
    {{-- Customer & Location Information --}}
    <div class="col-lg-6">
        <section class="card p-3 p-lg-4 mb-3 mb-lg-4">
            <h2 class="h6 fw-bold mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-person-fill text-success"></i>
                Informasi Pelanggan
            </h2>
            
            <div class="mb-3 pb-3 border-bottom">
                <div class="text-muted small mb-1">Nama Pelanggan</div>
                <div class="fw-semibold">{{ $assignment->order->user->name }}</div>
            </div>
            
            @if($assignment->order->user->phone)
            <div class="mb-3 pb-3 border-bottom">
                <div class="text-muted small mb-1">Nomor Telepon</div>
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-semibold">{{ $assignment->order->user->phone }}</span>
                    <a href="tel:{{ $assignment->order->user->phone }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-telephone"></i>
                    </a>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $assignment->order->user->phone) }}" 
                       class="btn btn-sm btn-outline-success" target="_blank">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                </div>
            </div>
            @endif
            
            <div class="mb-3 pb-3 border-bottom">
                <div class="text-muted small mb-1">Alamat Lokasi</div>
                <div class="fw-semibold mb-2">{{ $assignment->order->address }}</div>
                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($assignment->order->address) }}" 
                   class="btn btn-sm btn-outline-primary" target="_blank">
                    <i class="bi bi-geo-alt me-1"></i>Buka di Google Maps
                </a>
            </div>
            
            @if($assignment->order->notes)
            <div>
                <div class="text-muted small mb-1">Catatan Khusus</div>
                <div class="alert alert-info mb-0 d-flex gap-2">
                    <i class="bi bi-chat-left-text-fill flex-shrink-0"></i>
                    <div>{{ $assignment->order->notes }}</div>
                </div>
            </div>
            @endif
        </section>
    </div>
</div>

{{-- Work Evidence Section --}}
@if($assignment->evidence)
<div class="card p-3 p-lg-4 mb-4">
    <h2 class="h6 fw-bold mb-3 d-flex align-items-center gap-2">
        <i class="bi bi-camera-fill text-primary"></i>
        Dokumentasi Pekerjaan
    </h2>
    
    <div class="row g-3">
        @if($assignment->evidence->photo_before)
        <div class="col-md-6">
            <div class="border rounded p-2">
                <div class="text-muted small fw-semibold mb-2">Foto Sebelum</div>
                <a href="{{ Storage::url($assignment->evidence->photo_before) }}" 
                   data-lightbox="evidence" 
                   data-title="Foto Sebelum Pengerjaan">
                    <img src="{{ Storage::url($assignment->evidence->photo_before) }}" 
                         alt="Foto Sebelum" 
                         class="img-fluid rounded"
                         style="width: 100%; height: 250px; object-fit: cover; cursor: pointer;">
                </a>
            </div>
        </div>
        @endif
        
        @if($assignment->evidence->photo_after)
        <div class="col-md-6">
            <div class="border rounded p-2">
                <div class="text-muted small fw-semibold mb-2">Foto Sesudah</div>
                <a href="{{ Storage::url($assignment->evidence->photo_after) }}" 
                   data-lightbox="evidence" 
                   data-title="Foto Sesudah Pengerjaan">
                    <img src="{{ Storage::url($assignment->evidence->photo_after) }}" 
                         alt="Foto Sesudah" 
                         class="img-fluid rounded"
                         style="width: 100%; height: 250px; object-fit: cover; cursor: pointer;">
                </a>
            </div>
        </div>
        @endif
    </div>
    
    @if($assignment->evidence->description)
    <div class="mt-3">
        <div class="text-muted small fw-semibold mb-2">Catatan Pekerjaan</div>
        <div class="alert alert-secondary mb-0">{{ $assignment->evidence->description }}</div>
    </div>
    @endif
</div>
@endif

{{-- Update Progress Form --}}
@if(in_array($assignment->status, ['diterima', 'sedang_dikerjakan'], true))
<div class="card p-3 p-lg-4">
    <h2 class="h6 fw-bold mb-3 d-flex align-items-center gap-2">
        <i class="bi bi-arrow-repeat text-success"></i>
        Perbarui Progress Pekerjaan
    </h2>
    
    <form method="POST" enctype="multipart/form-data" action="{{ route('cleaner.jobs.update', $assignment) }}">
        @csrf 
        @method('PATCH')
        
        @if($assignment->status === 'diterima')
            <input type="hidden" name="status" value="sedang_dikerjakan">
            
            <div class="alert alert-info d-flex align-items-start gap-2 mb-3">
                <i class="bi bi-info-circle-fill flex-shrink-0"></i>
                <div>
                    <strong>Memulai Pekerjaan</strong><br>
                    <small>Upload foto kondisi sebelum pengerjaan untuk memulai pekerjaan ini.</small>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Foto Sebelum Pengerjaan <span class="text-danger">*</span>
                </label>
                <input type="file" 
                       name="photo_before" 
                       accept="image/jpeg,image/jpg,image/png,image/gif" 
                       class="form-control @error('photo_before') is-invalid @enderror" 
                       id="photoBefore"
                       required>
                @error('photo_before')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">Format: JPG, PNG, GIF. Maksimal 5MB.</div>
                <div id="previewBefore" class="mt-2"></div>
            </div>
        @else
            <input type="hidden" name="status" value="selesai">
            
            <div class="alert alert-success d-flex align-items-start gap-2 mb-3">
                <i class="bi bi-check-circle-fill flex-shrink-0"></i>
                <div>
                    <strong>Menyelesaikan Pekerjaan</strong><br>
                    <small>Upload foto hasil pengerjaan untuk menyelesaikan pekerjaan ini.</small>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Foto Sesudah Pengerjaan <span class="text-danger">*</span>
                </label>
                <input type="file" 
                       name="photo_after" 
                       accept="image/jpeg,image/jpg,image/png,image/gif" 
                       class="form-control @error('photo_after') is-invalid @enderror" 
                       id="photoAfter"
                       required>
                @error('photo_after')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">Format: JPG, PNG, GIF. Maksimal 5MB.</div>
                <div id="previewAfter" class="mt-2"></div>
            </div>
        @endif
        
        <div class="mb-3">
            <label class="form-label fw-semibold">Catatan Pekerjaan (Opsional)</label>
            <textarea name="description" 
                      rows="4" 
                      class="form-control @error('description') is-invalid @enderror" 
                      placeholder="Tambahkan catatan tentang pengerjaan (kondisi ruangan, kendala, dll)">{{ old('description', $assignment->evidence?->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">Maksimal 2000 karakter.</div>
        </div>
        
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success d-flex align-items-center gap-2">
                @if($assignment->status === 'diterima')
                    <i class="bi bi-play-circle-fill"></i>
                    <span>Mulai Pekerjaan</span>
                @else
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Selesaikan Pekerjaan</span>
                @endif
            </button>
            <a href="{{ route('cleaner.jobs.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@else
<div class="card p-3 p-lg-4">
    <div class="text-center py-4">
        <i class="bi bi-check-circle fs-1 text-success mb-3 d-block"></i>
        <h3 class="h5 fw-bold mb-2">Pekerjaan Telah Selesai</h3>
        <p class="text-muted mb-0">Pekerjaan ini telah diselesaikan pada {{ $assignment->completed_at->format('d M Y, H:i') }}</p>
    </div>
</div>
@endif
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css">
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Photo Before Preview
    const photoBeforeInput = document.getElementById('photoBefore');
    const previewBeforeDiv = document.getElementById('previewBefore');
    
    if (photoBeforeInput) {
        photoBeforeInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewBeforeDiv.innerHTML = '<img src="' + e.target.result + '" class="img-fluid rounded border" style="max-height: 200px;">';
                }
                reader.readAsDataURL(file);
            }
        });
    }
    
    // Photo After Preview
    const photoAfterInput = document.getElementById('photoAfter');
    const previewAfterDiv = document.getElementById('previewAfter');
    
    if (photoAfterInput) {
        photoAfterInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewAfterDiv.innerHTML = '<img src="' + e.target.result + '" class="img-fluid rounded border" style="max-height: 200px;">';
                }
                reader.readAsDataURL(file);
            }
        });
    }
});
</script>
@endpush
