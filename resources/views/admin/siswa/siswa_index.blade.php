@extends('layouts.dashboard.master')

@section('content')
    <div class="main">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h5 class="m-0 font-weight-bold text-primary">{{ $title }}</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <a href="{{ route($routePrefix . '.create') }}" class="btn btn-primary btn-sm">Tambah
                                        Siswa</a>
                                </div>
                                <div class="col-md-6">
                                    {!! Form::open(['route' => $routePrefix . '.index', 'method' => 'GET', 'class' => 'd-flex']) !!}
                                    <div class="input-group">
                                        <input name="search" type="text" class="form-control"
                                            value="{{ request('search') }}" placeholder="Cari Nama Siswa"
                                            aria-label="Cari Nama">
                                        <button class="btn btn-outline-primary bx bx-search" id="button-addon2"
                                            type="submit"></button>
                                    </div>
                                    {!! Form::close() !!}
                                </div>
                            </div>
                            <div class="table-responsive mt-3">
                                <table class="{{ config('app.table_style') }}">
                                    <thead class="{{ config('app.thead_style') }}">
                                        <tr>
                                            <th>No</th>
                                            <th>Wali Murid</th>
                                            <th>Nama (NISN)</th>
                                            <th>Tanggal Lahir</th>
                                            <th>Nama Kelas</th>
                                            <th>Kelas</th>
                                            <th>Angkatan</th>
                                            <th>Biaya SPP</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($models as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item->wali->name ?? 'Belum ada Wali Murid' }}</td>
                                                <td>{{ $item->nama }} ({{ $item->nisn }})</td>
                                                <td>{{ $item->tanggal_lahir }}</td>
                                                <td>{{ $item->nama_kelas }}</td>
                                                <td>{{ $item->kelas }}</td>
                                                <td>{{ $item->angkatan }}</td>
                                                <td>{{ formatRupiah($item->biaya?->total_tagihan) }}</td>
                                                <td>{{ $item->status }}</td>
                                                <td>
                                                    {!! Form::open([
                                                        'route' => [$routePrefix . '.destroy', $item->id],
                                                        'method' => 'DELETE',
                                                        'class' => 'delete-form',
                                                        'id' => 'delete-form-' . $item->id,
                                                    ]) !!}
                                                    <a href="{{ route($routePrefix . '.show', $item->id) }}"
                                                        class="btn btn-info btn-sm"><i class="fa fa-eye"></i> Detail</a>
                                                    <a href="{{ route($routePrefix . '.edit', $item->id) }}"
                                                        class="btn btn-warning btn-sm mx-2"><i class="fa fa-edit"></i>
                                                        Edit</a>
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
                                <div class="mt-3">
                                    {!! $models->links('pagination::bootstrap-4') !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
