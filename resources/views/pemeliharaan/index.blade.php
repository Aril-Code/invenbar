<x-app-layout>
    <x-slot name="titlePage">Data Pemeliharaan</x-slot>

    <!-- Toolbar -->
    <div class="row mb-3">
        <div class="col-md-6 mb-2 mb-md-0">
            <a href="{{ route('pemeliharaan.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>Tambah Pemeliharaan
            </a>
        </div>
        <div class="col-md-6">
            <form method="GET" action="{{ route('pemeliharaan.index') }}">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Cari kode/nama barang..." value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Card Tabel -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 3%;">#</th>
                            <th style="width: 12%;">Kode</th>
                            <th style="width: 20%;">Barang</th>
                            <th class="text-center" style="width: 12%;">Tanggal</th>
                            <th class="text-center" style="width: 13%;">Jenis</th>
                            <th class="text-center" style="width: 12%;">Biaya</th>
                            <th style="width: 13%;">Teknisi</th>
                            <th class="text-center" style="width: 10%;">Status</th>
                            <th class="text-center" style="width: 5%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pemeliharaans as $index => $pemeliharaan)
                            <tr>
                                <td class="text-center text-muted">{{ $pemeliharaans->firstItem() + $index }}</td>
                                <td><code class="text-primary fw-bold">{{ $pemeliharaan->kode_pemeliharaan }}</code></td>
                                <td>
                                    <div class="fw-semibold">{{ $pemeliharaan->barang->nama_barang }}</div>
                                    <small class="text-muted">{{ $pemeliharaan->barang->kode_barang }}</small>
                                </td>
                                <td class="text-center">
                                    <i class="bi bi-calendar3 text-muted me-1"></i>
                                    {{ $pemeliharaan->tanggal_pemeliharaan->format('d/m/Y') }}
                                </td>
                                <td class="text-center">
                                    @php
                                        $jenisBadge = match($pemeliharaan->jenis_pemeliharaan) {
                                            'Rutin' => ['color' => 'info', 'icon' => 'clock-history'],
                                            'Perbaikan' => ['color' => 'warning', 'icon' => 'wrench'],
                                            'Pengecekan' => ['color' => 'primary', 'icon' => 'search'],
                                            'Pembersihan' => ['color' => 'success', 'icon' => 'droplet'],
                                            default => ['color' => 'secondary', 'icon' => 'gear']
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $jenisBadge['color'] }} {{ $jenisBadge['color'] == 'warning' ? 'text-dark' : '' }}">
                                        <i class="bi bi-{{ $jenisBadge['icon'] }} me-1"></i>{{ $pemeliharaan->jenis_pemeliharaan }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <strong class="text-success">Rp {{ number_format($pemeliharaan->biaya, 0, ',', '.') }}</strong>
                                </td>
                                <td>
                                    @if($pemeliharaan->teknisi)
                                        <i class="bi bi-person-badge text-muted me-1"></i>{{ $pemeliharaan->teknisi }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @php
                                        $statusBadge = match($pemeliharaan->status) {
                                            'Dijadwalkan' => ['color' => 'secondary', 'icon' => 'clock'],
                                            'Sedang Dikerjakan' => ['color' => 'warning', 'icon' => 'tools'],
                                            'Selesai' => ['color' => 'success', 'icon' => 'check-circle'],
                                            'Dibatalkan' => ['color' => 'danger', 'icon' => 'x-circle'],
                                            default => ['color' => 'secondary', 'icon' => 'question']
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $statusBadge['color'] }} {{ $statusBadge['color'] == 'warning' ? 'text-dark' : '' }}">
                                        <i class="bi bi-{{ $statusBadge['icon'] }} me-1"></i>{{ $pemeliharaan->status }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('pemeliharaan.show', $pemeliharaan) }}" 
                                           class="btn btn-info text-white" 
                                           data-bs-toggle="tooltip" 
                                           title="Detail">
                                            <i class="bi bi-eye-fill"></i>
                                        </a>
                                        <a href="{{ route('pemeliharaan.edit', $pemeliharaan) }}" 
                                           class="btn btn-warning" 
                                           data-bs-toggle="tooltip" 
                                           title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <form action="{{ route('pemeliharaan.destroy', $pemeliharaan) }}" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-danger btn-sm" 
                                                    data-bs-toggle="tooltip" 
                                                    title="Hapus">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="bi bi-tools display-1 opacity-50 d-block mb-2"></i>
                                        <p class="mb-0">Belum ada data pemeliharaan</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted small">
                    @if($pemeliharaans->total() > 0)
                        Menampilkan <strong>{{ $pemeliharaans->firstItem() }}</strong> - 
                        <strong>{{ $pemeliharaans->lastItem() }}</strong> dari 
                        <strong>{{ $pemeliharaans->total() }}</strong> data
                    @else
                        Tidak ada data
                    @endif
                </div>
                <div>
                    {{ $pemeliharaans->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>