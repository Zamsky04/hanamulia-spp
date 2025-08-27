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
                                <div class="col-md-2">
                                    <a href="{{ route($routePrefix . '.create') }}" class="btn btn-primary">Tambah
                                        Tagihan</a>
                                </div>
                                <div class="col-md-12">
                                    {!! Form::open(['route' => $routePrefix . '.index', 'method' => 'GET']) !!}
                                    <div class="row justify-content-end gx-2 mx-4">
                                        <div class="col-md-2 col-sm-12">
                                            {!! Form::text('search', request('search'), [
                                                'class' => 'form-control',
                                                'placeholder' => 'Pencarian Data Siswa',
                                            ]) !!}
                                        </div>
                                        {{-- <div class="col-md-2 col-sm-12">
                                            {!! Form::select('biaya_id', $biayaList, request('biaya_id'), [
                                                'class' => 'form-control',
                                                'placeholder' => 'Biaya',
                                            ]) !!}
                                        </div> --}}
                                        <div class="col-md-2 col-sm-12">
                                            {!! Form::select('nama_kelas', getNamaKelas(), request('nama_kelas'), [
                                                'class' => 'form-control',
                                                'placeholder' => 'Nama Kelas',
                                            ]) !!}
                                        </div>
                                        <div class="col-md-2 col-sm-12">
                                            {!! Form::select(
                                                'status',
                                                [
                                                    '' => 'Pilih Status',
                                                    'lunas' => 'Lunas',
                                                    'baru' => 'Baru',
                                                    'angsur' => 'Angsur',
                                                ],
                                                request('status'),
                                                ['class' => 'form-control'],
                                            ) !!}
                                        </div>
                                        <div class="col-md-2 col-sm-12">
                                            {!! Form::selectMonth('bulan', request('bulan'), ['class' => 'form-control', 'placeholder' => 'Pilih Bulan']) !!}
                                        </div>
                                        <div class="col-md-1 col-sm-12">
                                            {!! Form::selectRange('tahun', 2021, date('Y'), request('tahun', date('Y')), ['class' => 'form-control']) !!}
                                        </div>
                                        <div class="col-md-1 col-sm-12">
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
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>Tanggal Tagihan</th>
                                            <th>Jenis</th>
                                            <th>Status</th>
                                            <th>Total Tagihan</th>
                                            <th width="22%">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($models as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item->siswa->nama }}
                                                    ({{ $item->siswa->nisn }})
                                                </td>
                                                <td>{{ $item->tanggal_tagihan->translatedFormat('l d F Y') }}</td>
                                                <td>{{ $item->jenis }}</td>
                                                <td>
                                                    <span class="badge rounded-pill bg-{{ $item->status_style }}">
                                                        {{ $item->status }}
                                                    </span>
                                                </td>
                                                <td>{{ formatRupiah($item->tagihanDetails->sum('jumlah_biaya')) }}</td>
                                                <td>
                                                    {!! Form::open([
                                                        'route' => [$routePrefix . '.destroy', $item->id],
                                                        'method' => 'DELETE',
                                                        'class' => 'delete-form',
                                                        'id' => 'delete-form-' . $item->id,
                                                    ]) !!}
                                                    <a href="{{ route($routePrefix . '.show', [
                                                        $item->id,
                                                        'siswa_id' => $item->siswa->id,
                                                        'bulan' => $item->tanggal_tagihan->format('m'),
                                                        'tahun' => $item->tanggal_tagihan->format('Y'),
                                                    ]) }}"
                                                        class="btn btn-info btn-sm mx-3"><i class="fa fa-eye"></i>
                                                        Detail</a>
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
                                                <td colspan="7">Data Tidak ada</td>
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
