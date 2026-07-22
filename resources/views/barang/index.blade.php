<x-main-layout :title-page="__('Barang')">
    <div class="card">
        <div class="card-body">
            @include('barang.partials.toolbar')
            <x-notif-alert class="mt-4" />
        </div>

        @include('barang.partials.list-barang')

        <div class="card-body">
            {{ $barangs->links() }}
        </div>
    </div>

    {{-- Modal konfirmasi hapus --}}
    @include('components.modal-delete')

    <script>
        const deleteModal = document.getElementById('deleteModal');

        deleteModal.addEventListener('show.bs.modal', function (event) {
            const tombolHapus = event.relatedTarget;
            const urlHapus = tombolHapus.getAttribute('data-url');

            const formHapus = document.getElementById('deleteForm');
            formHapus.action = urlHapus;
        });
    </script>
</x-main-layout>
