@extends('layouts.dashboard.master')

@section('content')
    <section id="user">
        <div class="main">
            <div class="container-xxl flex-grow-1 container-p-y">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h5 class="m-0 font-weight-bold text-primary">DATA PEMBAYARAN</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                {!! Form::open(['route' => 'pembayaran.index', 'method' => 'GET']) !!}
                                <div class="row gx-2">
                                    <div class="col-md-3 col-sm-12">
                                        {!! Form::text('search', request('seacrh'), [
                                            'class' => 'form-control',
                                            'placeholder' => 'Pencarian Data Siswa',
                                        ]) !!}
                                    </div>
                                    <div class="col-md-2 col-sm-12">
                                        {!! Form::select(
                                            'status',
                                            [
                                                '' => 'Pilih Status',
                                                'sudah-konfimasi' => 'Sudah Dikonfirmasi',
                                                'belum-konfimasi' => 'Belum Dikonfirmasi',
                                            ],
                                            request('status'),
                                            ['class' => 'form-control'],
                                        ) !!}
                                    </div>
                                    <div class="col-md-2 col-sm-12">
                                        {!! Form::selectMonth('bulan', request('bulan'), ['class' => 'form-control', 'placeholder' => 'Pilih Bulan']) !!}
                                    </div>
                                    <div class="col-md-2 col-sm-12">
                                        {!! Form::selectRange('tahun', 2021, date('Y'), request('tahun'), ['class' => 'form-control']) !!}
                                    </div>
                                    <div class="col-md-2 col-sm-12">
                                        <button class="btn btn-primary" type="submit">Tampil</button>
                                    </div>
                                </div>
                                {!! Form::close() !!}
                            </div>
                        </div>
                        <div class="table-responsive mt-3">
                            <table class="{{ config('app.table_style') }}">
                                <thead class="{{ config('app.thead_style') }}">
                                    <tr>
                                        <th width="1%">No</th>
                                        <th>Nama</th>
                                        <th>Metode Pembayaran</th>
                                        <th>Status Konfirmasi</th>
                                        <th>Tanggal Konfirmasi</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($models as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                {{ $item->tagihan->siswa->nama }} ({{ $item->tagihan->siswa->nisn }})
                                            </td>
                                            <td>{{ $item->metode_pembayaran }}</td>
                                            <td>{{ $item->status_konfirmasi }}</td>
                                            <td>
                                                <span class="badge rounded-pill bg-{{ $item->status_style }}">
                                                    @if ($item->tanggal_konfirmasi == null)
                                                        Belum Dikonfirmasi
                                                    @else
                                                        {{ optional($item->tanggal_konfirmasi)->translatedFormat(config('app.format_tanggal')) }}
                                                    @endif
                                                </span>
                                            </td>
                                            <td>
                                                {!! Form::open([
                                                    'route' => ['pembayaran.destroy', $item->id],
                                                    'method' => 'DELETE',
                                                    'class' => 'delete-form',
                                                    'id' => 'delete-form-' . $item->id,
                                                ]) !!}
                                                {{-- <a href="{{ route($routePrefix . '.edit', $item->id) }}"
                                                    class="btn btn-warning btn-sm"><i class="fa fa-edit"></i> Edit</a> --}}
                                                <a href="{{ route('pembayaran.show', $item->id) }}"
                                                    class="btn btn-info btn-sm mx-3"><i class="fa fa-eye"></i> Detail</a>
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
