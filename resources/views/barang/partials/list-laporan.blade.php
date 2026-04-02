<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Lokasi</th>
            <th>Jumlah</th>
            <th>Satuan</th>
            <th>Kondisi</th>
            <th>Tgl. Pengadaan</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($barangs as $index => $barang)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $barang->kode_barang }}</td>
                <td>{{ $barang->nama_barang }}</td>
                <td>{{ $barang->kategori->nama_kategori }}</td>
                <td>{{ $barang->lokasi->nama_lokasi }}</td>
                <td>{{ $barang->jumlah }}</td>
                <td>{{ $barang->satuan }}</td>
                <td>{{ $barang->kondisi }}</td>
                <td>{{ date('d-m-Y', strtotime($barang->tanggal_pengadaan)) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

@if(empty($barangs) || count($barangs) == 0)
    <p style="text-align: center;">Tidak ada data.</p>
@endif