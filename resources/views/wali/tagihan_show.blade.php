@extends('layouts.dashboard.master')

@section('js')
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
    <script>
        $(document).ready(function() {
            $("#pay-button").click(function() {
                var orderId = $("#order_id").val();
                var total = $("#total").val();
                var url = "/walimurid/pembayaranmidtrans?tagihan_id={{ $tagihan->id }}";
                $.getJSON(url,
                    function(data, textStatus, jqXHR) {
                        console.log(data);
                        snap.pay(data.snapToken, {
                            onSuccess: function(result) {
                                window.location.href = window.location.href + "?check=true";
                            },
                            // Optional
                            onPending: function(result) {
                                window.location.href = window.location.href + "?check=true";
                            },
                            // Optional
                            onError: function(result) {
                                window.location.href = window.location.href + "?check=true";
                            }
                        });
                    }
                );
            });
        });
    </script>
@endsection

@section('content')
    <section id="user">
        <div class="main">
            <div class="container-xxl flex-grow-1 container-p-y">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h5 class="m-0 font-weight-bold text-primary">TAGIHAN SPP {{ strtoupper($siswa->nama) }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 col-md-1">
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td rowspan="8" width="100" class="align-top">
                                            <img src="{{ \Storage::url($siswa->foto ?? 'images/no-image.jpg') }}"
                                                alt="{{ $siswa->nama }}" width="100">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="120">NISN</td>
                                        <td>: {{ $siswa->nisn }}</td>
                                    </tr>
                                    <tr>
                                        <td>Nama</td>
                                        <td>: {{ $siswa->nama }}</td>
                                    </tr>
                                    <tr>
                                        <td>Kelas</td>
                                        <td>: {{ $siswa->kelas }}</td>
                                    </tr>
                                    <tr>
                                        <td>Nama Kelas</td>
                                        <td>: {{ $siswa->nama_kelas }}</td>
                                    </tr>
                                    <tr>
                                        <td>Angkatan</td>
                                        <td>: {{ $siswa->angkatan }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <table>
                                    <tr>
                                        <td>Nama Sekolah</td>
                                        <td>: SDTQ Hana Mulia</td>
                                    </tr>
                                    <tr>
                                        <td>No. Tagihan</td>
                                        <td>: {{ $tagihan->getNomorTagihan() }}</td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal Tagihan</td>
                                        <td>: {{ $tagihan->tanggal_tagihan->translatedFormat('d F Y') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal Akhir Pembayaran</td>
                                        <td>: {{ $tagihan->tanggal_jatuh_tempo->translatedFormat('d F Y') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Status Pembayaran</td>
                                        <td>: {{ $tagihan->getStatusTagihanWali() }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2"><a href="{{ route('invoice.show', $tagihan->id) }}"
                                                target="blank"><i class="fa fa-file-pdf"></i>
                                                Cetak Invoice Pembayaran</a>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <table class="table table-sm table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <td width="1%">No</td>
                                    <td>Nama Tagihan</td>
                                    <td class="text-end">Jumlah Tagihan</td>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tagihan->tagihanDetails as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->nama_biaya }}</td>
                                        <td class="text-end">{{ formatRupiah($item->jumlah_biaya) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2" class="text-center fw-bold">Total Pembayaran</td>
                                    <td class="text-end fw-bold">
                                        {{ formatRupiah($tagihan->tagihanDetails->sum('jumlah_biaya')) }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                        <div class="alert alert-secondary mt-3" role="alert">
                            <h5>Pembayaran Otomatis</h5>
                            <p>Pembayaran otomatis menggunakan pihak ketiga, anda akan dikenakan biaya tambahan sebesar RP.
                                4000,-</p>
                            <p>Status Pembayaran: <b>{{ getStatusPembayaranTeks($statusPembayaran) }}</b></p>
                            <button id="pay-button" class="btn btn-primary">Bayar Sekarang</button>
                        </div>
                        <div class="alert alert-secondary mt-4" role="alert" style="color:black">
                            Pembayaran Bisa dilakukan dengan cara langsung ke Staff TU sekolah atau di transfer melalui
                            rekening milik sekolah dibawah ini : <br />
                            <u><i>Jangan Melakukan transfer selain ke Rekening dibawah ini</i>.</u>
                            <br />
                            Silahkan lihat tata cara melakukan pembayaran melalui
                            <a href="{{ route('panduan.pembayaran', 'atm') }}" target="blank">ATM</a> atau
                            <a href="{{ route('panduan.pembayaran', 'internet-banking') }}" target="blank">Internet
                                Banking</a> <br>
                        </div>
                        <ul>
                            <li><a href="{{ route('panduan.pembayaran', 'atm') }}" target="blank">Lihat Cara Pembayaran
                                    Melalui ATM</a></li>
                            <li><a href="{{ route('panduan.pembayaran', 'internet-banking') }}" target="blank">Lihat Cara
                                    Pembayaran Melalui Internet Banking</a></li>
                        </ul>
                        <div class="alert alert-secondary mt-4">
                            Setelah melakukan pembayaran, silahkan upload bukti pembayaran melalui tombol konfirmasi yang
                            ada dibawah ini :
                        </div>
                        <div class="row">
                            @foreach ($bankSekolah as $itemBank)
                                <div class="col-md-6">
                                    <div class="alert alert-dark">
                                        <table width="100%">
                                            <tbody>
                                                <tr>
                                                    <td width="30%">Bank Tujuan</td>
                                                    <td>: {{ $itemBank->nama_bank }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Nomor Rekening</td>
                                                    <td>: {{ $itemBank->nomor_rekening }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Atas Nama</td>
                                                    <td>: {{ $itemBank->nama_rekening }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <a href="{{ route('wali.pembayaran.create', [
                                            'tagihan_id' => $tagihan->id,
                                            'bank_sekolah_id' => $itemBank->id,
                                        ]) }}"
                                            class="btn btn-primary mt-3">Konfirmasi Pembayaran</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
