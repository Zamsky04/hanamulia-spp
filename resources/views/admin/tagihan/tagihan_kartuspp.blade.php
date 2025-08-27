<div class="card shadow mb-4">
    <h5 class="card-header">KARTU SPP</h5>
    <div class="card-body">
        <table class="table table-bordered">
            <thead class="{{ config('app.thead_style') }}">
                <tr>
                    <th width="1%" style="text-align: center">No</th>
                    <th style="text-align: start">Bulan</th>
                    <th style="text-align: center">Jumlah Tagihan</th>
                    <th style="text-align: center">Tanggal Bayar</th>
                    <th>Paraf</th>
                </tr>
            </thead>
            @foreach ($kartuSpp as $item)
                <tr class="item">
                    <td style="text-align: center">{{ $loop->iteration }}</td>
                    <td style="text-align: start">{{ $item['bulan'] . ' ' . $item['tahun'] }}</td>
                    <td style="text-align: end">{{ formatRupiah($item['total_tagihan']) }}</td>
                    <td style="text-align: end">{{ $item['tanggal_bayar'] }}</td>
                    <td>&nbsp;</td>
                </tr>
            @endforeach
        </table>
        <a href="{{ route('kartuspp.index', [
            'siswa_id' => $siswa->id,
            'tahun' => getTahunAjaran(),
        ]) }}"
            class="mt-3" target="blank"><i class="fa fa-print"></i> Cetak Kartu SPP
            {{ request('tahun') }}</a>
    </div>
</div>
