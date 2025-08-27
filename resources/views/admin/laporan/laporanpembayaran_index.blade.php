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
                                <table class="{{ config('app.table_style') }}">
                                    <thead class="{{ config('app.thead_style') }}">
                                        <tr>
                                            <th width="1%">No</th>
                                            <th>Nama</th>
                                            <th>Nama Kelas</th>
                                            <th>Tanggal Bayar</th>
                                            <th>Metode Bayar</th>
                                            <th>Status Konfirmasi</th>
                                            <th>Tanggal Konfirmasi</th>
                                            <th>Jumlah Bayar</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($pembayaran as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item->tagihan->siswa->nama }} ({{ $item->tagihan->siswa->nisn }})
                                                </td>
                                                <td>{{ $item->tagihan->siswa->nama_kelas }}</td>
                                                <td>{{ $item->tanggal_bayar->translatedFormat(config('app.format_tanggal')) }}
                                                </td>
                                                <td>{{ $item->metode_pembayaran }}</td>
                                                <td>{{ $item->status_konfirmasi }}</td>
                                                <td>{{ optional($item->tanggal_konfirmasi)->translatedFormat(config('app.format_tanggal')) }}
                                                </td>
                                                <td class="text-end">{{ formatRupiah($item->jumlah_bayar) }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center">Data Tidak Ada</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="7" class="text-center fw-bold">Total Pembayaran</td>
                                            <td class="text-end fw-bold">
                                                {{ formatRupiah($pembayaran->sum('jumlah_bayar')) }}
                                            </td>
                                        </tr>
                                    </tfoot>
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
