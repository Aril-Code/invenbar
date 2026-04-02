<x-app-layout>
    <x-slot name="titlePage">Data Peminjaman</x-slot>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <!-- Toolbar -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>Tambah Peminjaman
                    </a>
                </div>
                <div class="col-md-6">
                    <form method="GET" action="{{ route('peminjaman.index') }}">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Cari kode/nama peminjam..." 
                                   value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tabel -->
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Barang</th>
                            <th>Peminjam</th>
                            <th>Jumlah</th>
                            <th>Tgl Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjamen as $index => $pinjam)
                            <tr>
                                <td>{{ $peminjamen->firstItem() + $index }}</td>
                                <td><strong>{{ $pinjam->kode_peminjaman }}</strong></td>
                                <td>{{ $pinjam->barang->nama_barang }}</td>
                                <td>{{ $pinjam->nama_peminjam }}</td>
                                <td>{{ $pinjam->jumlah_pinjam }} {{ $pinjam->barang->satuan }}</td>
                                <td>{{ $pinjam->tanggal_pinjam->format('d/m/Y') }}</td>
                                <td>{{ $pinjam->tanggal_jatuh_tempo->format('d/m/Y') }}</td>
                                <td>
                                    @php
                                        $badgeClass = match($pinjam->status) {
                                            'dipinjam' => 'bg-warning',
                                            'dikembalikan' => 'bg-success',
                                            'terlambat' => 'bg-danger',
                                            default => 'bg-secondary'
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">
                                        {{ ucfirst($pinjam->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('peminjaman.show', $pinjam) }}" 
                                           class="btn btn-sm btn-info text-white">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        
                                        @if($pinjam->status != 'dikembalikan')
                                            <form action="{{ route('peminjaman.kembalikan', $pinjam) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success"
                                                        onclick="return confirm('Kembalikan barang ini?')">
                                                    <i class="bi bi-arrow-return-left"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-1"></i>
                                    <p class="mt-2">Tidak ada data peminjaman</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $peminjamen->links() }}
            </div>
        </div>
    </div>
</x-app-layout>