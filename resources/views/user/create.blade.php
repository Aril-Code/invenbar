<x-main-layout title-page="{{ __('Tambah User') }}">
    <div class="card">
        <form class="card col-lg-6" action="{{ route('user.store') }}" method="POST">
            <div class="card-body">
                @include('user.partials._form')
            </div>
        </form>
    </div>
</x-main-layout>