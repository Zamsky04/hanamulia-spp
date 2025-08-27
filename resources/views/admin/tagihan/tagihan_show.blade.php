@extends('layouts.dashboard.master')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card shadow mb-4">
            @include('admin.tagihan.tagihan_datasiswa')
        </div>
        <div class="row mt-2">
            <div class="col-md-5">
                @include('admin.tagihan.tagihan_data_tagihan')
                @include('admin.tagihan.tagihan_data_pembayaran')
                @include('admin.tagihan.tagihan_form_pembayaran')
                <div class="col-md-7">
                    @include('admin.tagihan.tagihan_kartuspp')
                </div>
            </div>
        </div>
    @endsection

    @section('footer')
        <script>
            $('.delete-btn').click(function(e) {
                e.preventDefault(); // Mencegah pengiriman form secara langsung

                var user_id = $(this).attr('data-id'); // Mengambil ID dari atribut data-id
                var form_id = '#delete-form-' + user_id; // Mengambil ID form yang sesuai

                swal({
                    title: "Kamu Yakin?",
                    text: "Mau dihapus data pembayaran ini? ",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                }).then((willDelete) => {
                    if (willDelete) {
                        $(form_id).submit(); // Submit form jika dikonfirmasi
                    }
                });
            });
        </script>
    @endsection
