@extends('layouts.app')

@section('title', 'Daftar Kuis')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3">Daftar Kuis</h1>
            <p class="text-muted mb-0">Kelola kuis yang tersedia di EduBridge.</p>
        </div>
        <a href="{{ route('kuis.create') }}" class="btn btn-success">Tambah Kuis</a>
    </div>

    @if($kuis->isEmpty())
        <div class="alert alert-info">Belum ada kuis. Silakan tambahkan kuis baru.</div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Judul</th>
                        <th>Jenis</th>
                        <th>Durasi (menit)</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kuis as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->judul }}</td>
                            <td>{{ ucfirst($item->jenis) }}</td>
                            <td>{{ $item->durasi }}</td>
                            <td>
                                <span class="badge {{ $item->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('kuis.show', $item) }}" class="btn btn-sm btn-primary">Detail</a>
                                <a href="{{ route('kuis.edit', $item) }}" class="btn btn-sm btn-warning">Ubah</a>
                                <form action="{{ route('kuis.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kuis ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $kuis->links() }}
    @endif
@endsection
