@extends('layouts.app')

@section('title', 'Alamat Tersimpan')

@section('content')
@include('partials.alerts')

<div class="mb-4">
    <span class="kc-section-eyebrow"><i class="bi bi-geo-alt-fill"></i> Data Pengantaran</span>
    <h1 class="h2 fw-bold mb-2 mt-1">Alamat Tersimpan</h1>
    <p class="kc-muted mb-0">Kelola alamat kos atau asrama untuk mempermudah pemesanan layanan.</p>
</div>

<div class="row g-4 align-items-start">
    <div class="col-lg-5">
        <section class="card kc-card p-4">
            <h2 class="h5 fw-bold mb-3"><i class="bi bi-plus-circle text-success me-2"></i>Tambah Alamat</h2>
            <form method="POST" action="{{ route('mahasiswa.addresses.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="label" class="form-label fw-semibold">Label alamat</label>
                    <input id="label" name="label" type="text" class="form-control" maxlength="80" value="{{ old('label') }}" placeholder="Contoh: Kos, Asrama" required>
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label fw-semibold">Alamat lengkap</label>
                    <textarea id="address" name="address" class="form-control" rows="3" maxlength="1000" required>{{ old('address') }}</textarea>
                </div>
                <div class="mb-3">
                    <label for="notes" class="form-label fw-semibold">Catatan untuk petugas <span class="kc-muted fw-normal">(opsional)</span></label>
                    <textarea id="notes" name="notes" class="form-control" rows="2" maxlength="2000" placeholder="Patokan lokasi atau instruksi tambahan">{{ old('notes') }}</textarea>
                </div>
                <div class="form-check mb-3">
                    <input id="is_primary" name="is_primary" type="checkbox" value="1" class="form-check-input">
                    <label for="is_primary" class="form-check-label">Jadikan alamat utama</label>
                </div>
                <button type="submit" class="btn btn-success w-100">
                    <i class="bi bi-bookmark-plus me-1"></i> Simpan Alamat
                </button>
            </form>
        </section>
    </div>

    <div class="col-lg-7">
        <h2 class="h5 fw-bold mb-3">Daftar Alamat <span class="badge rounded-pill text-bg-light border">{{ $addresses->count() }}</span></h2>
        @if($addresses->isEmpty())
            <div class="card kc-card p-4 text-center">
                <i class="bi bi-pin-map fs-1 kc-muted mb-2"></i>
                <p class="kc-muted mb-0">Belum ada alamat tersimpan. Tambahkan alamat menggunakan formulir ini.</p>
            </div>
        @else
            <div class="d-flex flex-column gap-3">
                @foreach($addresses as $address)
                    <article class="card kc-card p-3 p-md-4">
                        <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                            <div>
                                <h3 class="h6 fw-bold mb-1">{{ $address->label }}</h3>
                                <p class="mb-1">{{ $address->address }}</p>
                                @if($address->notes)
                                    <p class="small kc-muted mb-0"><i class="bi bi-info-circle me-1"></i>{{ $address->notes }}</p>
                                @endif
                            </div>
                            @if($address->is_primary)
                                <span class="badge rounded-pill text-bg-success flex-shrink-0">Utama</span>
                            @endif
                        </div>

                        <details>
                            <summary class="small fw-semibold kc-link-green">Ubah alamat</summary>
                            <form method="POST" action="{{ route('mahasiswa.addresses.update', $address) }}" class="mt-3">
                                @csrf
                                @method('PATCH')
                                <div class="mb-3">
                                    <label for="label-{{ $address->id }}" class="form-label small fw-semibold">Label</label>
                                    <input id="label-{{ $address->id }}" name="label" type="text" class="form-control" maxlength="80" value="{{ $address->label }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="address-{{ $address->id }}" class="form-label small fw-semibold">Alamat lengkap</label>
                                    <textarea id="address-{{ $address->id }}" name="address" class="form-control" rows="2" maxlength="1000" required>{{ $address->address }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="notes-{{ $address->id }}" class="form-label small fw-semibold">Catatan</label>
                                    <textarea id="notes-{{ $address->id }}" name="notes" class="form-control" rows="2" maxlength="2000">{{ $address->notes }}</textarea>
                                </div>
                                <div class="form-check mb-3">
                                    <input id="primary-{{ $address->id }}" name="is_primary" type="checkbox" value="1" class="form-check-input" @checked($address->is_primary)>
                                    <label for="primary-{{ $address->id }}" class="form-check-label">Jadikan alamat utama</label>
                                </div>
                                <button type="submit" class="btn btn-sm btn-success">Simpan Perubahan</button>
                            </form>
                        </details>

                        <form method="POST" action="{{ route('mahasiswa.addresses.destroy', $address) }}" class="mt-3 pt-3 border-top">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus alamat ini?')">
                                <i class="bi bi-trash me-1"></i> Hapus
                            </button>
                        </form>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
