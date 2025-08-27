@extends('layouts.dashboard.master')

@section('content')
    <section id="user">
        <div class="main">
            <div class="container-xxl flex-grow-1 container-p-y">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h5 class="m-0 font-weight-bold text-primary">{{ $title }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3 align-items-center">
                            <a href="{{ route($routePrefix . '.create') }}" class="btn btn-primary btn-sm">Tambah Data</a>
                        </div>

                        <div class="table-responsive">
                            <table class="{{ config('app.table_style') }}">
                                <thead class="{{ config('app.thead_style') }}">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Bank</th>
                                        <th>Kode Transfer</th>
                                        <th>Pemilik Rekening</th>
                                        <th>Nomor Rekening</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($models as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->nama_bank }}</td>
                                            <td>{{ $item->kode }}</td>
                                            <td>{{ $item->nama_rekening }}</td>
                                            <td>{{ $item->nomor_rekening }}</td>
                                            <td>
                                                {!! Form::open([
                                                    'route' => [$routePrefix . '.destroy', $item->id],
                                                    'method' => 'DELETE',
                                                    'class' => 'delete-form',
                                                    'id' => 'delete-form-' . $item->id,
                                                ]) !!}
                                                <a href="{{ route($routePrefix . '.edit', $item->id) }}"
                                                    class="btn btn-warning btn-sm mx-2"><i class="fa fa-edit"></i> Edit</a>
                                                {!! Form::button('<i class="fa fa-trash"></i> Hapus', [
                                                    'class' => 'btn btn-danger btn-sm delete-btn',
                                                    'data-id' => $item->id,
                                                    'type' => 'submit', // Ensure it's treated like a button
                                                    'style' => 'border-radius: .25rem; padding: .25rem .5rem;',
                                                ]) !!}
                                                {!! Form::close() !!}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4">Data Tidak ada</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            {!! $models->links('pagination::bootstrap-4') !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('footer')
    <script>
        $('.delete-btn').click(function(e) {
            e.preventDefault(); // Mencegah pengiriman form secara langsung

            var user_id = $(this).attr('data-id'); // Mengambil ID dari atribut data-id
            var form_id = '#delete-form-' + user_id; // Mengambil ID form yang sesuai

            swal({
                title: "Kamu Yakin?",
                text: "Mau dihapus data siswa dengan id " + user_id + "?",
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
