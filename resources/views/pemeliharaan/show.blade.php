<x-app-layout>
    <x-slot name="titlePage">Detail Pemeliharaan</x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle me-2"></i>Informasi Detail Pemeliharaan
                    </h5>
                </div>
                <div class="card-body p-4">
                    <!-- Kode dan Status -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-2">Kode Pemeliharaan</h6>
                            <h4><code class="text-primary">{{ $pemeliharaan->kode_pemeliharaan }}</code></h4>
                        </div>
                        <div class="col-md-6 text-md-end">
                            @php
                                $statusBadge = match($pemeliharaan->status) {
                                    'Dijadwalkan' => ['color' => 'secondary', 'icon' => 'clock'],
                                    'Sedang Dikerjakan' => ['color' => 'warning', 'icon' => 'tools'],
                                    'Selesai' => ['color' => 'success', 'icon' => 'check-circle'],
                                    'Dibatalkan' => ['color' => 'danger', 'icon' => 'x-circle'],
                                    default => ['color' => 'secondary', 'icon' => 'question']
                                };
                            @endphp
                            <span class="badge bg-{{ $statusBadge['color'] }} {{ $statusBadge['color'] == 'warning' ? 'text-dark' : '' }} fs-6 px-3 py-2">
                                <i class="bi bi-{{ $statusBadge['icon'] }} me-1"></i>{{ $pemeliharaan->status }}
                            </span>
                        </div>
                    </div>

                    <hr>

                    <!-- Data Barang -->
                    <h6 class="fw-bold mb-3 text-primary">
                        <i class="bi bi-box-seam me-2"></i>Data Barang
                    </h6>
                    
                    <table class="table table-bordered mb-4">
                        <tbody>
                            <tr>
                                <th style="width: 30%;">Kode Barang</th>
                                <td><code>{{ $pemeliharaan->barang->kode_barang }}</code></td>
                            </tr>
                            <tr>
                                <th>Nama Barang</th>
                                <td class="fw-semibold">{{ $pemeliharaan->barang->nama_barang }}</td>
                            </tr>
                            <tr>
                                <th>Kategori</th>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-tag me-1"></i>{{ $pemeliharaan->barang->kategori->nama_kategori }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Lokasi</th>
                                <td>
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                    {{ $pemeliharaan->barang->lokasi->nama_lokasi }}
                                </td>
                            </tr>
                            <tr>
                                <th>Kondisi Barang</th>
                                <td>
                                    @php
                                        $kondisiBadge = match($pemeliharaan->barang->kondisi) {
                                            'Baik' => 'bg-success',
                                            'Rusak Ringan' => 'bg-warning text-dark',
                                            'Rusak Berat' => 'bg-danger',
                                            default => 'bg-secondary'
                                        };
                                    @endphp
                                    <span class="badge {{ $kondisiBadge }}">{{ $pemeliharaan->barang->kondisi }}</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Detail Pemeliharaan -->
                    <h6 class="fw-bold mb-3 text-primary">
                        <i class="bi bi-tools me-2"></i>Detail Pemeliharaan
                    </h6>
                    
                    <table class="table table-bordered mb-4">
                        <tbody>
                            <tr>
                                <th style="width: 30%;">Tanggal Pemeliharaan</th>
                                <td>
                                    <i class="bi bi-calendar3 text-muted me-1"></i>
                                    {{ $pemeliharaan->tanggal_pemeliharaan->format('d F Y') }}
                                </td>
                            </tr>
                            <tr>
                                <th>Jenis Pemeliharaan</th>
                                <td>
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
                            </tr>
                            <tr>
                                <th>Deskripsi</th>
                                <td>{{ $pemeliharaan->deskripsi }}</td>
                            </tr>
                            <tr>
                                <th>Biaya</th>
                                <td>
                                    <strong class="text-success fs-5">Rp {{ number_format($pemeliharaan->biaya, 0, ',', '.') }}</strong>
                                </td>
                            </tr>
                            <tr>
                                <th>Teknisi</th>
                                <td>
                                    @if($pemeliharaan->teknisi)
                                        <i class="bi bi-person-badge text-primary me-1"></i>
                                        {{ $pemeliharaan->teknisi }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            @if($pemeliharaan->tanggal_selesai)
                                <tr>
                                    <th>Tanggal Selesai</th>
                                    <td>
                                        <i class="bi bi-check-circle text-success me-1"></i>
                                        {{ $pemeliharaan->tanggal_selesai->format('d F Y') }}
                                    </td>
                                </tr>
                            @endif
                            @if($pemeliharaan->catatan)
                                <tr>
                                    <th>Catatan</th>
                                    <td>{{ $pemeliharaan->catatan }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>

                    <!-- Info Petugas dan Waktu -->
                    <h6 class="fw-bold mb-3 text-primary">
                        <i class="bi bi-person-circle me-2"></i>Informasi Sistem
                    </h6>
                    
                    <table class="table table-bordered mb-4">
                        <tbody>
                            <tr>
                                <th style="width: 30%;">Dicatat Oleh</th>
                                <td>{{ $pemeliharaan->user->name }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Dibuat</th>
                                <td>{{ $pemeliharaan->created_at->format('d F Y, H:i') }} WIB</td>
                            </tr>
                            <tr>
                                <th>Terakhir Diupdate</th>
                                <td>{{ $pemeliharaan->updated_at->format('d F Y, H:i') }} WIB</td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-2 justify-content-end mt-4">
                        <a href="{{ route('pemeliharaan.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Kembali
                        </a>
                        <a href="{{ route('pemeliharaan.edit', $pemeliharaan) }}" class="btn btn-warning">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </a>
                        <form action="{{ route('pemeliharaan.destroy', $pemeliharaan) }}" 
                              method="POST" 
                              class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus data pemeliharaan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash me-1"></i>Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>