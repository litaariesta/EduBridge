@extends('layouts.app')

@section('title', 'Tambah Kuis')

@section('content')
    <div class="mb-3">
        <h1 class="h3">Tambah Kuis Baru</h1>
        <p class="text-muted">Lengkapi data kuis untuk ditampilkan di sistem EduBridge.</p>
    </div>

    <form action="{{ route('kuis.store') }}" method="POST">
        @csrf

        @include('kuis._form', ['kuis' => null])

        <button type="submit" class="btn btn-primary">Simpan Kuis</button>
        <a href="{{ route('kuis.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
