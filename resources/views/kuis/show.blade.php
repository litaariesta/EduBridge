@extends('layouts.app')

@section('title', 'Detail Kuis')

@section('content')
    <div class="mb-3 d-flex justify-content-between align-items-start">
        <div>
            <h1 class="h3">Detail Kuis</h1>
            <p class="text-muted">Menampilkan informasi lengkap kuis.</p>
        </div>
        <div>
            <a href="{{ route('kuis.edit', $kuis) }}" class="btn btn-warning">Ubah</a>
            <a href="{{ route('kuis.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">{{ $kuis->judul }}</h4>
            <p class="text-muted">Jenis: <strong>{{ ucfirst($kuis->jenis) }}</strong></p>
            <p class="text-muted">Durasi: <strong>{{ $kuis->durasi }} menit</strong></p>
            <p class="text-muted">Status: 
                <span class="badge {{ $kuis->is_active ? 'bg-success' : 'bg-secondary' }}">
                    {{ $kuis->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </p>
            <hr>
            <h5>Deskripsi</h5>
            <p>{{ $kuis->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
            <hr>
            <p class="text-muted mb-0">Dibuat pada {{ $kuis->created_at->format('d M Y H:i') }}</p>
        </div>
    </div>
@endsection
