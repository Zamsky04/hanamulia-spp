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
                        <div class="table-responsive mt-3">
                            <table class="table table-light ">
                                <thead>
                                    <tr>
                                        <td colspan="2" class="bg-secondary text-white fw-bold">Informasi Siswa</td>
                                    </tr>
                                    <tr>
                                        <td>Nama Siswa</td>
                                        <td>: {{ $model->tagihan->siswa->nama }}</td>
                                    </tr>
                                    <tr>
                                        <td>Nama Wali</td>
                                        <td>: {{ $model->wali->name }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" class="bg-secondary text-white fw-bold">Informasi Tagihan</td>
                                    </tr>
                                    {{-- <tr>
                                        <td width="18%">No</td>
                                        <td>: {{ $model->id }}</td>
                                    </tr> --}}
                                    <tr>
                                        <td width="18%">No Tagihan</td>
                                        <td>: {{ $model->tagihan_id }}</td>
                                    </tr>
                                    <tr>
                                        <td>Invoice Tagihan</td>
                                        <td>: <a href="{{ route('invoice.show', $model->tagihan->id) }}" target="blank"><i
                                                    class="fa fa-file-pdf"></i>
                                                Cetak</a>
                                        </td>
                                    </tr>
                                    {{-- <tr>
                                        <td>ID Tagihan</td>
                                        <td>
                                            <table class="table table-sm">
                                                <thead>
                                                    <th>No</th>
                                                    <th>Nama Biaya</th>
                                                    <th>Jumlah</th>
                                                </thead>
                                                <tbody>
                                                    @foreach ($model->tagihan->tagihanDetails as $item)
                                                        <tr>
                                                            <td>{{ $loop->iteration }}</td>
                                                            <td>{{ $item->nama_biaya }}</td>
                                                            <td>{{ formatRupiah($item->jumlah_biaya) }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr> --}}
                                    <tr>
                                        <td>Total Tagihan</td>
                                        <td>: {{ formatRupiah($model->tagihan->tagihanDetails->sum('jumlah_biaya')) }}</td>
                                    </tr>
                                    @if ($model->metode_pembayaran != 'manual')
                                        <tr>
                                            <td colspan="2" class="bg-secondary text-white fw-bold">Informasi Bank
                                                Pengirim
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Bank Pengirim</td>
                                            <td>: {{ $model->waliBank->nama_bank }}</td>
                                        </tr>
                                        <tr>
                                            <td>Nomor Rekening</td>
                                            <td>: {{ $model->waliBank->nomor_rekening }}</td>
                                        </tr>
                                        <tr>
                                            <td>Pemilik Rekening</td>
                                            <td>: {{ $model->waliBank->nama_rekening }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" class="bg-secondary text-white fw-bold">Informasi Bank Tujuan
                                                Transfer</td>
                                        </tr>
                                        <tr>
                                            <td>Bank Tujuan Transfer</td>
                                            <td>: {{ $model->bankSekolah->nama_bank }}</td>
                                        </tr>
                                        <tr>
                                            <td>Nomor Rekening</td>
                                            <td>: {{ $model->bankSekolah->nomor_rekening }}</td>
                                        </tr>
                                        <tr>
                                            <td>Atas Nama</td>
                                            <td>: {{ $model->bankSekolah->nama_rekening }}</td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <td colspan="2" class="bg-secondary text-white fw-bold">Informasi Pembayaran</td>
                                    </tr>
                                    <tr>
                                        <td>Metode Pembayaran</td>
                                        <td>: {{ $model->metode_pembayaran }}</td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal Pembayaran</td>
                                        <td>: {{ optional($model->tanggal_bayar)->translatedFormat('d F Y H:i:s') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Jumlah Total Tagihan </td>
                                        <td>: {{ formatRupiah($model->tagihan->tagihanDetails->sum('jumlah_biaya')) }}</td>
                                    </tr>
                                    <tr>
                                        <td>Jumlah Yang Dibayar</td>
                                        <td>: {{ formatRupiah($model->jumlah_bayar) }}</td>
                                    </tr>
                                    <tr>
                                        <td>Bukti Pembayaran</td>
                                        <td>:
                                            <a href="javascript:void(0)"
                                                onclick="popupCenter({url: '{{ \Storage::url($model->bukti_bayar) }}', title: 'Bukti Pembayaran', w: 500, h: 500});  ">
                                                Lihat Bukti Bayar
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Status Konfirmasi</td>
                                        <td>: {{ $model->status_konfirmasi }}</td>
                                    </tr>
                                    <tr>
                                        <td>Status Pembayaran</td>
                                        <td>: {{ $model->tagihan->getStatusTagihanWali() }}</td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal Konfirmasi</td>
                                        <td>: {{ optional($model->tanggal_konfirmasi)->translatedFormat('d F Y') }}
                                        </td>
                                    </tr>
                                </thead>
                            </table>
                            @if ($model->tanggal_konfirmasi != null)
                                <div class="alert alert-primary" role="alert">
                                    <h4 class="text-center">Tagihan ini sudah Lunas</h4>
                                </div>
                                <a href="{{ route('kwitansipembayaran.show', $model->id) }}" target="blank">
                                    <i class="fa fa-file-pdf"></i>Download
                                    Kwitansi</a>
                            @else
                                {!! Form::open([
                                    'route' => ['wali.pembayaran.destroy', $model->id],
                                    'method' => 'DELETE',
                                    'class' => 'delete-form',
                                    'id' => 'delete-form-' . $model->id,
                                ]) !!}
                                {!! Form::button('<i class="fa fa-trash"></i> Batalkan Konfirmasi Pembayaran ini', [
                                    'class' => 'btn btn-danger btn-sm delete-btn mt-3',
                                    'data-id' => $model->id,
                                    'type' => 'submit', // Ensure it's treated like a button
                                    'style' => 'border-radius: .25rem; padding: .25rem .5rem;',
                                ]) !!}
                                {!! Form::close() !!}
                            @endif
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
                text: "Mau Hapus data pembayaran ini",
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
