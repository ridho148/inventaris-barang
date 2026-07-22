<x-main-layout :title-page="__('Edit lokasi')">
    <div class="row">
        <form class="card col-lg-6" action="{{ route('lokasi.update', $lokasi->id) }}" method="POST">
            @csrf
            <div class="card-body">
                @method('PUT')
                @include('lokasi.partials._form', ['update' => true])
            </div>
        </form>
    </div>
</x-main-layout>
