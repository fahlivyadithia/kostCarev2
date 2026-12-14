@extends('layouts.app')
@section('title', 'Daftar Petugas')
@section('content')
<div class="mb-4"><p class="text-success fw-semibold mb-1">TIM LAPANGAN</p><h1 class="h3 fw-bold">Petugas Kebersihan</h1><p class="text-muted">Daftar petugas serta jumlah tugas yang ditangani.</p></div>
<div class="card p-3 p-lg-4"><div class="table-responsive"><table class="table"><thead><tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Total penugasan</th></tr></thead><tbody>@forelse($cleaners as $cleaner)<tr><td>{{ $cleaner->name }}</td><td>{{ $cleaner->email }}</td><td>{{ $cleaner->phone ?: '—' }}</td><td>{{ $cleaner->assignments_count }}</td></tr>@empty<tr><td colspan="4" class="text-center text-muted">Belum ada akun petugas. Buat akun cleaner melalui database/seeder.</td></tr>@endforelse</tbody></table></div>{{ $cleaners->links() }}</div>
@endsection
