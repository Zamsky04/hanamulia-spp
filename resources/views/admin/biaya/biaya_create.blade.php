@extends('layouts.dashboard.master')

@section('content')
    <div class="main">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h5 class="card-header">{{ $title }}</h5>
                </div>
                <div class="card-body">
                    <!-- Form utama untuk input data -->
                    {!! Form::model($model, [
                        'route' => $route,
                        'method' => $method,
                    ]) !!}

                    @if (request()->filled('parent_id'))
                        <h3>Info {{ $parentData->nama }}</h3>
                        {!! Form::hidden('parent_id', $parentData->id) !!}
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <td>Parent ID</td>
                                    <td>Nama Biaya</td>
                                    <td>Jumlah</td>
                                    <td>Aksi</td>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($parentData->children as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->nama }}</td>
                                        <td>{{ formatRupiah($item->jumlah) }}</td>
                                        <td>
                                            <!-- Form penghapusan khusus untuk tiap item -->
                                            {!! Form::open([
                                                'route' => ['delete-biaya.item', $item->id],
                                                'method' => 'DELETE', // Tetap gunakan POST
                                                'class' => 'delete-form',
                                                'id' => 'delete-form-' . $item->id,
                                            ]) !!}
                                            @csrf
                                            @method('POST')
                                            {!! Form::button('<i class="fa fa-trash"></i> Hapus', [
                                                'class' => 'btn btn-danger btn-sm delete-btn',
                                                'data-id' => $item->id,
                                                'type' => 'submit', // Gunakan type="submit" agar form bisa dikirim
                                            ]) !!}
                                            {!! Form::close() !!}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif

                    <!-- Form utama untuk submit data -->
                    <div class="form-group mt-1">
                        <label for="nama">Nama Biaya</label>
                        {!! Form::text('nama', null, ['class' => 'form-control', 'autofocus']) !!}
                        <span class="text-danger">{{ $errors->first('nama') }}</span>
                    </div>

                    <div class="form-group mt-3">
                        <label for="jumlah">Jumlah / Nominal</label>
                        {!! Form::text('jumlah', null, ['class' => 'form-control rupiah']) !!}
                        <span class="text-danger">{{ $errors->first('jumlah') }}</span>
                    </div>

                    <!-- Tombol simpan hanya ada dalam form utama -->
                    {!! Form::submit($button, ['class' => 'btn btn-primary mt-3']) !!}
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
@endsection

@section('footer')
    <script>
        $(document).ready(function() {
            // Event listener untuk tombol hapus
            $('.delete-btn').click(function(e) {
                e.preventDefault(); // Mencegah pengiriman form secara langsung

                var user_id = $(this).data('id'); // Mengambil ID dari atribut data-id
                var form_id = '#delete-form-' + user_id; // Mengambil ID form yang sesuai

                console.log('ID Form yang akan dihapus: ', form_id); // Debugging

                // Konfirmasi hapus menggunakan SweetAlert
                swal({
                    title: "Kamu Yakin?",
                    text: "Mau dihapus data biaya ini?",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                }).then((willDelete) => {
                    if (willDelete) {
                        $(form_id).submit(); // Submit form jika dikonfirmasi
                    }
                });
            });
        });
    </script>
@endsection
