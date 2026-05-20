<div class="mb-3">
    <label for="judul" class="form-label">Judul Kuis</label>
    <input type="text" name="judul" id="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', optional($kuis)->judul) }}" required>
    @error('judul')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea name="deskripsi" id="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="4">{{ old('deskripsi', optional($kuis)->deskripsi) }}</textarea>
    @error('deskripsi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="jenis" class="form-label">Jenis</label>
        <input type="text" name="jenis" id="jenis" class="form-control @error('jenis') is-invalid @enderror" value="{{ old('jenis', optional($kuis)->jenis ?? 'latihan') }}" required>
        <div class="form-text">Contoh: latihan, ujian, evaluasi.</div>
        @error('jenis')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3 mb-3">
        <label for="durasi" class="form-label">Durasi (menit)</label>
        <input type="number" name="durasi" id="durasi" class="form-control @error('durasi') is-invalid @enderror" value="{{ old('durasi', optional($kuis)->durasi ?? 0) }}" min="0" required>
        @error('durasi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3 mb-3 d-flex align-items-end">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', optional($kuis)->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Aktif</label>
        </div>
    </div>
</div>
