<x-app-layout>
    <x-slot name="titlePage">Tambah Pemeliharaan</x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-tools me-2"></i>Form Pemeliharaan Barang
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('pemeliharaan.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <!-- Kode Pemeliharaan - Auto Generate -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Kode Pemeliharaan</label>
                                <input type="text" class="form-control bg-light" value="Auto Generate" disabled>
                                <small class="text-muted">Kode akan dibuat otomatis</small>
                            </div>

                            <!-- Tanggal Pemeliharaan -->
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_pemeliharaan" class="form-label fw-semibold">
                                    Tanggal Pemeliharaan <span class="text-danger">*</span>
                                </label>
                                <input type="date" 
                                       class="form-control @error('tanggal_pemeliharaan') is-invalid @enderror" 
                                       id="tanggal_pemeliharaan" 
                                       name="tanggal_pemeliharaan" 
                                       value="{{ old('tanggal_pemeliharaan', date('Y-m-d')) }}"
                                       required>
                                @error('tanggal_pemeliharaan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Barang -->
                        <div class="mb-3">
                            <label for="barang_id" class="form-label fw-semibold">
                                Barang <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('barang_id') is-invalid @enderror" 
                                    id="barang_id" 
                                    name="barang_id" 
                                    required>
                                <option value="">Pilih Barang</option>
                                @foreach($barangs as $barang)
                                    <option value="{{ $barang->id }}" {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
                                        [{{ $barang->kode_barang }}] {{ $barang->nama_barang }} - {{ $barang->lokasi->nama_lokasi }}
                                    </option>
                                @endforeach
                            </select>
                            @error('barang_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <!-- Jenis Pemeliharaan -->
                            <div class="col-md-6 mb-3">
                                <label for="jenis_pemeliharaan" class="form-label fw-semibold">
                                    Jenis Pemeliharaan <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('jenis_pemeliharaan') is-invalid @enderror" 
                                        id="jenis_pemeliharaan" 
                                        name="jenis_pemeliharaan" 
                                        required>
                                    <option value="">Pilih Jenis</option>
                                    <option value="Rutin" {{ old('jenis_pemeliharaan') == 'Rutin' ? 'selected' : '' }}>
                                        <i class="bi bi-clock-history"></i> Rutin
                                    </option>
                                    <option value="Perbaikan" {{ old('jenis_pemeliharaan') == 'Perbaikan' ? 'selected' : '' }}>
                                        Perbaikan
                                    </option>
                                    <option value="Pengecekan" {{ old('jenis_pemeliharaan') == 'Pengecekan' ? 'selected' : '' }}>
                                        Pengecekan
                                    </option>
                                    <option value="Pembersihan" {{ old('jenis_pemeliharaan') == 'Pembersihan' ? 'selected' : '' }}>
                                        Pembersihan
                                    </option>
                                </select>
                                @error('jenis_pemeliharaan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label fw-semibold">
                                    Status <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" 
                                        name="status" 
                                        required>
                                    <option value="Dijadwalkan" {{ old('status', 'Dijadwalkan') == 'Dijadwalkan' ? 'selected' : '' }}>
                                        Dijadwalkan
                                    </option>
                                    <option value="Sedang Dikerjakan" {{ old('status') == 'Sedang Dikerjakan' ? 'selected' : '' }}>
                                        Sedang Dikerjakan
                                    </option>
                                    <option value="Selesai" {{ old('status') == 'Selesai' ? 'selected' : '' }}>
                                        Selesai
                                    </option>
                                    <option value="Dibatalkan" {{ old('status') == 'Dibatalkan' ? 'selected' : '' }}>
                                        Dibatalkan
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label fw-semibold">
                                Deskripsi Pemeliharaan <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                      id="deskripsi" 
                                      name="deskripsi" 
                                      rows="3"
                                      placeholder="Jelaskan detail pemeliharaan yang akan dilakukan..."
                                      required>{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <!-- Biaya -->
                            <div class="col-md-6 mb-3">
                                <label for="biaya" class="form-label fw-semibold">Biaya Pemeliharaan</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" 
                                           class="form-control @error('biaya') is-invalid @enderror" 
                                           id="biaya" 
                                           name="biaya" 
                                           value="{{ old('biaya', 0) }}"
                                           min="0"
                                           step="1000">
                                    @error('biaya')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <small class="text-muted">Kosongkan jika tidak ada biaya</small>
                            </div>

                            <!-- Teknisi -->
                            <div class="col-md-6 mb-3">
                                <label for="teknisi" class="form-label fw-semibold">Nama Teknisi</label>
                                <input type="text" 
                                       class="form-control @error('teknisi') is-invalid @enderror" 
                                       id="teknisi" 
                                       name="teknisi" 
                                       value="{{ old('teknisi') }}"
                                       placeholder="Nama teknisi yang menangani">
                                @error('teknisi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Tanggal Selesai -->
                        <div class="mb-3">
                            <label for="tanggal_selesai" class="form-label fw-semibold">Tanggal Selesai</label>
                            <input type="date" 
                                   class="form-control @error('tanggal_selesai') is-invalid @enderror" 
                                   id="tanggal_selesai" 
                                   name="tanggal_selesai" 
                                   value="{{ old('tanggal_selesai') }}">
                            <small class="text-muted">Isi jika pemeliharaan sudah selesai</small>
                            @error('tanggal_selesai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Catatan -->
                        <div class="mb-4">
                            <label for="catatan" class="form-label fw-semibold">Catatan Tambahan</label>
                            <textarea class="form-control @error('catatan') is-invalid @enderror" 
                                      id="catatan" 
                                      name="catatan" 
                                      rows="2"
                                      placeholder="Catatan atau keterangan tambahan (opsional)">{{ old('catatan') }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('pemeliharaan.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-1"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i>Simpan Pemeliharaan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>