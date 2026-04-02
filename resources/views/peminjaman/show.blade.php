<x-app-layout>
    <x-slot name="titlePage">Detail Peminjaman</x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle me-2"></i>Informasi Peminjaman
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Kode Peminjaman</div>
                        <div class="col-md-8">
                            <strong>{{ $peminjaman->kode_peminjaman }}</strong>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Status</div>
                        <div class="col-md-8">
                            @php
                                $badgeClass = match($peminjaman->status) {
                                    'dipinjam' => 'bg-warning',
                                    'dikembalikan' => 'bg-success',
                                    'terlambat' => 'bg-danger',
                                    default => 'bg-secondary'
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">
                                {{ ucfirst($peminjaman->status) }}
                            </span>
                        </div>
                    </div>

                    <hr>

                    <h6 class="fw-bold mb-3">Data Barang</h6>
                    
                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Nama Barang</div>
                        <div class="col-md-8">{{ $peminjaman->barang->nama_barang }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Kode Barang</div>
                        <div class="col-md-8">{{ $peminjaman->barang->kode_barang }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Jumlah Pinjam</div>
                        <div class="col-md-8">
                            <strong>{{ $peminjaman->jumlah_pinjam }} {{ $peminjaman->barang->satuan }}</strong>
                        </div>
                    </div>

                    <hr>

                    <h6 class="fw-bold mb-3">Data Peminjam</h6>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Nama Peminjam</div>
                        <div class="col-md-8">{{ $peminjaman->nama_peminjam }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">No. Identitas</div>
                        <div class="col-md-8">{{ $peminjaman->no_identitas }}</div>
                    </div>

                    <hr>

                    <h6 class="fw-bold mb-3">Waktu Peminjaman</h6>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Tanggal Pinjam</div>
                        <div class="col-md-8">{{ $peminjaman->tanggal_pinjam->format('d F Y') }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Jatuh Tempo</div>
                        <div class="col-md-8">{{ $peminjaman->tanggal_jatuh_tempo->format('d F Y') }}</div>
                    </div>

                    @if($peminjaman->tanggal_kembali)
                        <div class="row mb-3">
                            <div class="col-md-4 text-muted">Tanggal Kembali</div>
                            <div class="col-md-8">{{ $peminjaman->tanggal_kembali->format('d F Y') }}</div>
                        </div>
                    @endif

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Petugas</div>
                        <div class="col-md-8">{{ $peminjaman->user->name }}</div>
                    </div>

                    @if($peminjaman->keterangan)
                        <hr>
                        <h6 class="fw-bold mb-3">Keterangan</h6>
                        <p class="text-muted">{{ $peminjaman->keterangan }}</p>
                    @endif

                    <div class="d-flex gap-2 justify-content-end mt-4">
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Kembali
                        </a>
                        
                        @if($peminjaman->status != 'dikembalikan')
                            <form action="{{ route('peminjaman.kembalikan', $peminjaman) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success"
                                        onclick="return confirm('Kembalikan barang ini?')">
                                    <i class="bi bi-arrow-return-left me-1"></i>Kembalikan
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>