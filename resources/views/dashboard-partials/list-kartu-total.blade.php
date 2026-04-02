<div class="row">
    @php
    $kartus = [
        [
            'text' => 'TOTAL BARANG',
            'total' => $jumlahBarang,
            'route' => 'barang.index',
            'icon' => 'bi-box-seam',
            'color' => 'primary',
        ],
        [
            'text' => 'TOTAL KATEGORI',
            'total' => $jumlahKategori,
            'route' => 'kategori.index',
            'icon' => 'bi-tag',
            'color' => 'secondary',
        ],
        [
            'text' => 'TOTAL LOKASI',
            'total' => $jumlahLokasi,
            'route' => 'lokasi.index',
            'icon' => 'bi-geo-alt',
            'color' => 'success',
        ],
        [
            'text' => 'TOTAL USER',
            'total' => $jumlahUser,
            'route' => 'user.index',
            'icon' => 'bi-people',
            'color' => 'danger',
            'role' => 'admin',
        ],
    ];
    @endphp

    @foreach ($kartus as $kartu)
        @php
        $text = $kartu['text'];
        $total = $kartu['total'];
        $route = $kartu['route'];
        $icon = $kartu['icon'];
        $color = $kartu['color'];
        $role = $kartu['role'] ?? null;
        @endphp
        
        @if($role && Route::has($route))
            @if(Auth::check() && method_exists(Auth::user(), 'hasRole') && Auth::user()->hasRole($role))
                <x-kartu-total :text="$text" :route="$route" :total="$total" :icon="$icon" :color="$color" />
            @endif
        @elseif(Route::has($route))
            <x-kartu-total :text="$text" :route="$route" :total="$total" :icon="$icon" :color="$color" />
        @endif
    @endforeach
</div>