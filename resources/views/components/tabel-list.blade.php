<div class="card-body p-0 table-responsive">
    <table class="table table-striped">
        <thead>
            @isset($header)
            {{ $header }}
            @endisset
        </thead>
        
        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>