@props(['text', 'total', 'route', 'icon', 'color'])

<div class="col-xl-3 col-md-6 mb-4">
    <div class="card shadow py-2 border-{{ $color }}">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-{{ $color }} text-uppercase mb-1">
                        {{ $text }}
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        {{ $total }}
                    </div>
                </div>
                <div class="col-auto">
                    <i class="{{ $icon }} text-{{ $color }} fa-2x"></i>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <a href="{{ route($route) }}" class="text-secondary text-decoration-none">
                Lihat Selengkapnya
                <i class="bi bi-box-arrow-up-right"></i>
            </a>
        </div>
    </div>
</div>