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
                            <h4 class="mt-4">Laporan Pembayaran</h4>
                            Laporan Berdasarkan: {{ $title }}
                            <div class="table-responsive mt-3">
                                @if ($message)
                                    <div class="alert alert-warning text-center">
                                        {{ $message }}
                                    </div>
                                @else
                                    <table class="{{ config('app.table_style') }}">
                                        <thead class="{{ config('app.thead_style') }}">
                                            <tr>
                                                <th>No</th>
                                                <th>Nama Siswa</th>
                                                @foreach ($header as $bulan)
                                                    <th>{{ ubahNamaBulan($bulan) }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($dataRekap as $item)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $item['siswa']['nama'] }}</td>
                                                    @foreach ($item['dataTagihan'] as $itemTagihan)
                                                        <td>
                                                            @if ($itemTagihan['tanggal_lunas'] != '-')
                                                                {{ optional($itemTagihan['tanggal_lunas'])->format('d') }}/{{ optional($itemTagihan['tanggal_lunas'])->format('m') }}
                                                                <div>
                                                                    {{ optional($itemTagihan['tanggal_lunas'])->format('Y') }}
                                                                </div>
                                                            @else
                                                                -
                                                            @endif
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @endif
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
