@csrf

<div class="row mb-3">
    <div class="col-md-6">
        <x-form-input label="Kode Barang" name="kode_barang" :value="$barang->kode_barang ?? null" />
    </div>
    <div class="col-md-6">
        <x-form-input label="Nama Barang" name="nama_barang" :value="$barang->nama_barang ?? null" />
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-6">
        <label for="kategori_id" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
        <select class="form-select @error('kategori_id') is-invalid @enderror" id="kategori_id" name="kategori_id" required>
            <option value="">Pilih Kategori</option>
            @foreach($kategoris as $kat)
                <option value="{{ $kat->id }}" {{ (old('kategori_id', $barang->kategori_id ?? null) == $kat->id) ? 'selected' : '' }}>
                    {{ $kat->nama_kategori }}
                </option>
            @endforeach
        </select>
        @error('kategori_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="lokasi_id" class="form-label fw-semibold">Lokasi <span class="text-danger">*</span></label>
        <select class="form-select @error('lokasi_id') is-invalid @enderror" id="lokasi_id" name="lokasi_id" required>
            <option value="">Pilih Lokasi</option>
            @foreach($lokasis as $lok)
                <option value="{{ $lok->id }}" {{ (old('lokasi_id', $barang->lokasi_id ?? null) == $lok->id) ? 'selected' : '' }}>
                    {{ $lok->nama_lokasi }}
                </option>
            @endforeach
        </select>
        @error('lokasi_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-4">
        <x-form-input label="Jumlah" name="jumlah" :value="$barang->jumlah ?? 0" type="number" />
    </div>
    <div class="col-md-4">
        <x-form-input label="Satuan" name="satuan" :value="$barang->satuan ?? null" />
    </div>
    <div class="col-md-4">
        <label for="kondisi" class="form-label fw-semibold">Kondisi <span class="text-danger">*</span></label>
        <select class="form-select @error('kondisi') is-invalid @enderror" id="kondisi" name="kondisi" required>
            <option value="">Pilih Kondisi</option>
            <option value="Baik" {{ (old('kondisi', $barang->kondisi ?? null) == 'Baik') ? 'selected' : '' }}>Baik</option>
            <option value="Rusak Ringan" {{ (old('kondisi', $barang->kondisi ?? null) == 'Rusak Ringan') ? 'selected' : '' }}>Rusak Ringan</option>
            <option value="Rusak Berat" {{ (old('kondisi', $barang->kondisi ?? null) == 'Rusak Berat') ? 'selected' : '' }}>Rusak Berat</option>
        </select>
        @error('kondisi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<!-- TAMBAHKAN BAGIAN INI - Sumber Dana dan Tanggal Pengadaan -->
<div class="row mb-3">
    <div class="col-md-6">
        <label for="sumber_dana" class="form-label fw-semibold">Sumber Dana <span class="text-danger">*</span></label>
<select class="form-select @error('sumber_dana') is-invalid @enderror" id="sumber_dana" name="sumber_dana" required>
    <option value="">Pilih Sumber Dana</option>
    <option value="Pemerintah" {{ (old('sumber_dana', $barang->sumber_dana ?? null) == 'Pemerintah') ? 'selected' : '' }}>Pemerintah</option>
    <option value="Swalayan" {{ (old('sumber_dana', $barang->sumber_dana ?? null) == 'Swalayan') ? 'selected' : '' }}>Swalayan</option>
    <option value="Donatur" {{ (old('sumber_dana', $barang->sumber_dana ?? null) == 'Donatur') ? 'selected' : '' }}>Donatur</option>
</select>
        @error('sumber_dana')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        @php
        $tanggal = isset($barang->tanggal_pengadaan) ? 
                   date('Y-m-d', strtotime($barang->tanggal_pengadaan)) : 
                   date('Y-m-d');
        @endphp
        <x-form-input label="Tanggal Pengadaan" name="tanggal_pengadaan" type="date" :value="$tanggal" />
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-6">
        <label for="gambar" class="form-label fw-semibold">Gambar Barang</label>
        <input type="file" class="form-control @error('gambar') is-invalid @enderror" id="gambar" name="gambar" accept="image/*">
        <small class="text-muted">Format: JPG, PNG, JPEG. Maksimal 2MB</small>
        @error('gambar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        
        @if(isset($barang->gambar) && $barang->gambar)
            <div class="mt-2">
                <img src="{{ Storage::url($barang->gambar) }}" alt="Gambar Barang" class="img-thumbnail" style="max-height: 150px;">
            </div>
        @endif
    </div>
</div>

<div class="d-flex gap-2 justify-content-end mt-4">
    <a href="{{ route('barang.index') }}" class="btn btn-secondary">
        <i class="bi bi-x-circle me-1"></i>Batal
    </a>
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save me-1"></i>{{ isset($barang->id) ? 'Update' : 'Simpan' }}
    </button>
</div>