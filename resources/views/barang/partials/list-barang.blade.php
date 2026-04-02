<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th class="text-center" style="width: 3%;">#</th>
                <th style="width: 10%;">Kode</th>
                <th style="width: 22%;">Nama Barang</th>
                <th style="width: 13%;">Kategori</th>
                <th style="width: 15%;">Lokasi</th>
                <th class="text-center" style="width: 9%;">Jumlah</th>
                <th class="text-center" style="width: 11%;">Sumber Dana</th>
                <th class="text-center" style="width: 10%;">Kondisi</th>
                <th class="text-center" style="width: 7%;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($barangs as $index => $barang)
                <tr>
                    <td class="text-center text-muted">
                        {{ $barangs->firstItem() + $index }}
                    </td>
                    <td>
                        <code class="text-primary fw-bold">{{ $barang->kode_barang }}</code>
                    </td>
                    <td>
                        <div class="fw-semibold text-dark">{{ $barang->nama_barang }}</div>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border">
                            <i class="bi bi-tag me-1"></i>{{ $barang->kategori->nama_kategori }}
                        </span>
                    </td>
                    <td>
                        <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                        <span class="text-muted">{{ $barang->lokasi->nama_lokasi }}</span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-dark px-3">
                            {{ $barang->jumlah }} <small>{{ $barang->satuan }}</small>
                        </span>
                    </td>
                    <td class="text-center">
                        @php
                            $sumberDana = [
                                'Pemerintah' => ['color' => 'primary', 'icon' => 'building'],
                                'Swalayan' => ['color' => 'success', 'icon' => 'shop'],
                                'Donatur' => ['color' => 'warning', 'icon' => 'gift']
                            ];
                            $data = $sumberDana[$barang->sumber_dana ?? 'Pemerintah'];
                        @endphp
                        <span class="badge bg-{{ $data['color'] }} {{ $data['color'] == 'warning' ? 'text-dark' : '' }}">
                            <i class="bi bi-{{ $data['icon'] }} me-1"></i>{{ $barang->sumber_dana ?? 'Pemerintah' }}
                        </span>
                    </td>
                    <td class="text-center">
                        @php
                            $kondisiData = [
                                'Baik' => ['color' => 'success', 'icon' => 'check-circle-fill'],
                                'Rusak Ringan' => ['color' => 'warning', 'icon' => 'exclamation-triangle-fill'],
                                'Rusak Berat' => ['color' => 'danger', 'icon' => 'x-circle-fill']
                            ];
                            $kondisi = $kondisiData[$barang->kondisi] ?? ['color' => 'secondary', 'icon' => 'question-circle'];
                        @endphp
                        <span class="badge bg-{{ $kondisi['color'] }} {{ $kondisi['color'] == 'warning' ? 'text-dark' : '' }}">
                            <i class="bi bi-{{ $kondisi['icon'] }} me-1"></i>{{ $barang->kondisi }}
                        </span>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm" role="group">
                            @can('manage barang')
                                <a href="{{ route('barang.show', $barang->id) }}" 
                                   class="btn btn-info text-white" 
                                   data-bs-toggle="tooltip" 
                                   title="Lihat Detail">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <a href="{{ route('barang.edit', $barang->id) }}" 
                                   class="btn btn-warning" 
                                   data-bs-toggle="tooltip" 
                                   title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                            @endcan
                            
                            @can('delete barang')
                                <form action="{{ route('barang.destroy', $barang->id) }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus barang {{ $barang->nama_barang }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-danger btn-sm" 
                                            data-bs-toggle="tooltip" 
                                            title="Hapus">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center py-5">
                        <div class="d-flex flex-column align-items-center justify-content-center">
                            <div class="mb-3">
                                <i class="bi bi-inbox display-1 text-muted opacity-50"></i>
                            </div>
                            <h5 class="text-muted mb-2">Tidak Ada Data Barang</h5>
                            <p class="text-muted mb-3">Belum ada barang yang terdaftar dalam sistem.</p>
                            @can('manage barang')
                                <a href="{{ route('barang.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-circle me-1"></i>Tambah Barang Pertama
                                </a>
                            @endcan
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination dengan info -->
<div class="d-flex justify-content-between align-items-center mt-4">
    <div class="text-muted small">
        @if($barangs->total() > 0)
            Menampilkan <strong>{{ $barangs->firstItem() }}</strong> - <strong>{{ $barangs->lastItem() }}</strong> 
            dari <strong>{{ $barangs->total() }}</strong> barang
        @else
            Tidak ada data
        @endif
    </div>
    <div>
        {{ $barangs->links() }}
    </div>
</div>

@push('scripts')
<script>
    // Initialize Bootstrap tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    });
</script>
@endpush