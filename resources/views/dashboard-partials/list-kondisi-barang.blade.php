<div class="card-body">
    @php
    $kondisis = [
        ['judul' => 'Baik', 'jumlah' => $jumlahBarang ?? 0, 'kondisi' => $kondisiBaik ?? 0,
         'color' => 'success'],
        [
            'judul' => 'Rusak Ringan',
            'jumlah' => $jumlahBarang ?? 0,
            'kondisi' => $kondisiRusakRingan ?? 0,
            'color' => 'warning',
        ],
        [
            'judul' => 'Rusak Berat', 'jumlah' => $jumlahBarang ?? 0, 'kondisi' => $kondisiRusakBerat ?? 0,
         'color' => 'danger'],
    ];
    @endphp

    @foreach ($kondisis as $kondisi)
        @php
        extract($kondisi);
        @endphp
        
        <x-progress-kondisi :judul="$judul" :jumlah="$jumlah" :kondisi="$kondisi" :color="$color" />
    @endforeach
</div>