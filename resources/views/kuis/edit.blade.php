@extends('layouts.app')

@section('title', 'Ubah Kuis')

@section('content')
    <div class="mb-3">
        <h1 class="h3">Ubah Kuis</h1>
        <p class="text-muted">Perbarui data kuis sesuai kebutuhan.</p>
    </div>

    <form action="{{ route('kuis.update', $kuis) }}" method="POST">
        @csrf
        @method('PUT')

        @include('kuis._form', ['kuis' => $kuis])

        <button type="submit" class="btn btn-primary">Perbarui Kuis</button>
        <a href="{{ route('kuis.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
