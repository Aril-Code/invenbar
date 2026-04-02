<x-app-layout>
    <x-slot name="titlePage">Tambah Peminjaman</x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-plus-circle me-2"></i>Form Peminjaman Barang
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('peminjaman.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <!-- Kode Peminjaman - Auto Generate -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Kode Peminjaman</label>
                                <input type="text" class="form-control bg-light" value="Auto Generate" disabled>
                                <small class="text-muted">Kode akan dibuat otomatis</small>
                            </div>

                            <!-- Tanggal Pinjam -->
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_pinjam" class="form-label fw-semibold">
                                    Tanggal Pinjam <span class="text-danger">*</span>
                                </label>
                                <input type="date" 
                                       class="form-control @error('tanggal_pinjam') is-invalid @enderror" 
                                       id="tanggal_pinjam" 
                                       name="tanggal_pinjam" 
                                       value="{{ old('tanggal_pinjam', date('Y-m-d')) }}"
                                       required>
                                @error('tanggal_pinjam')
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
                                    <option value="{{ $barang->id }}" 
                                            data-stok="{{ $barang->jumlah }}"
                                            data-satuan="{{ $barang->satuan }}"
                                            {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
                                        {{ $barang->nama_barang }} - Stok: {{ $barang->jumlah }} {{ $barang->satuan }}
                                    </option>
                                @endforeach
                            </select>
                            @error('barang_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <!-- Nama Peminjam -->
                            <div class="col-md-6 mb-3">
                                <label for="nama_peminjam" class="form-label fw-semibold">
                                    Nama Peminjam <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('nama_peminjam') is-invalid @enderror" 
                                       id="nama_peminjam" 
                                       name="nama_peminjam" 
                                       value="{{ old('nama_peminjam') }}"
                                       placeholder="Nama lengkap peminjam"
                                       required>
                                @error('nama_peminjam')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- No Identitas -->
                            <div class="col-md-6 mb-3">
                                <label for="no_identitas" class="form-label fw-semibold">
                                    No. Identitas <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('no_identitas') is-invalid @enderror" 
                                       id="no_identitas" 
                                       name="no_identitas" 
                                       value="{{ old('no_identitas') }}"
                                       placeholder="KTP/NIP/NIM"
                                       required>
                                @error('no_identitas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <!-- Jumlah Pinjam -->
                            <div class="col-md-6 mb-3">
                                <label for="jumlah_pinjam" class="form-label fw-semibold">
                                    Jumlah Pinjam <span class="text-danger">*</span>
                                </label>
                                <input type="number" 
                                       class="form-control @error('jumlah_pinjam') is-invalid @enderror" 
                                       id="jumlah_pinjam" 
                                       name="jumlah_pinjam" 
                                       value="{{ old('jumlah_pinjam', 1) }}"
                                       min="1"
                                       required>
                                <small class="text-muted" id="stok-info">Pilih barang terlebih dahulu</small>
                                @error('jumlah_pinjam')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tanggal Jatuh Tempo -->
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_jatuh_tempo" class="form-label fw-semibold">
                                    Tanggal Jatuh Tempo <span class="text-danger">*</span>
                                </label>
                                <input type="date" 
                                       class="form-control @error('tanggal_jatuh_tempo') is-invalid @enderror" 
                                       id="tanggal_jatuh_tempo" 
                                       name="tanggal_jatuh_tempo" 
                                       value="{{ old('tanggal_jatuh_tempo') }}"
                                       required>
                                @error('tanggal_jatuh_tempo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Keterangan -->
                        <div class="mb-4">
                            <label for="keterangan" class="form-label fw-semibold">Keterangan</label>
                            <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                      id="keterangan" 
                                      name="keterangan" 
                                      rows="3"
                                      placeholder="Keterangan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-1"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i>Simpan Peminjaman
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Update info stok saat barang dipilih
        document.getElementById('barang_id').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const stok = selectedOption.dataset.stok;
            const satuan = selectedOption.dataset.satuan;
            const stokInfo = document.getElementById('stok-info');
            const jumlahInput = document.getElementById('jumlah_pinjam');
            
            if (stok) {
                stokInfo.textContent = `Stok tersedia: ${stok} ${satuan}`;
                jumlahInput.max = stok;
            } else {
                stokInfo.textContent = 'Pilih barang terlebih dahulu';
                jumlahInput.removeAttribute('max');
            }
        });
    </script>
</x-app-layout>