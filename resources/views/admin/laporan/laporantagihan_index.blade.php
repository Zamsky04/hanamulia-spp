@extends('layouts.dashboard.master_blank')

@section('content')
    <div class="main">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="card">
                        <h5 class="card-header"></h5>
                        <div class="card-body">
                            @include('layouts.laporan.laporan_header')
                            <h4 class="mt-4">Laporan Tagihan</h4>
                            Laporan Berdasarkan: {{ $title }}
                            <div class="table-responsive mt-3">
                                <table class="{{ config('app.table_style') }}">
                                    <thead class="{{ config('app.thead_style') }}">
                                        <tr>
                                            <th width="1%">No</th>
                                            <th>NISN</th>
                                            <th>Nama</th>
                                            <th>Nama Kelas</th>
                                            <th>Tanggal Tagihan</th>
                                            <th>Status</th>
                                            <th>Total Tagihan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($tagihan as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item->siswa->nisn }}</td>
                                                <td>{{ $item->siswa->nama }}</td>
                                                <td>{{ $item->siswa->nama_kelas }}</td>
                                                <td>{{ $item->tanggal_tagihan->translatedFormat(config('app.format_tanggal')) }}
                                                </td>
                                                <td>{{ $item->status }}</td>
                                                <td>{{ formatRupiah($item->tagihanDetails->sum('jumlah_biaya')) }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7">Data Tidak ada</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                {{-- <div class="mt-3">
                                    {!! $models->links() !!}
                                </div> --}}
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
