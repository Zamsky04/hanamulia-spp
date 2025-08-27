<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <title>Kartu SPP | SDTQ Hana Mulia
    </title>
    <link rel="shortcut icon" href="{{ asset('assets/logo/logo-hanamulia.ico') }}" />

    <style>
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
            font-size: 16px;
            line-height: 24px;
            font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
            color: #555;
        }

        .invoice-box table {
            width: 100%;
            line-height: inherit;
            text-align: left;
        }

        .invoice-box table td {
            padding: 5px;
            vertical-align: top;
        }

        .invoice-box table tr td:nth-child(2) {
            text-align: right;
        }

        .invoice-box table tr.top table td {
            padding-bottom: 20px;
        }

        .invoice-box table tr.top table td.title {
            font-size: 45px;
            line-height: 45px;
            color: #333;
        }

        .invoice-box table tr.information table td {
            padding-bottom: 40px;
        }

        .invoice-box table tr.heading td {
            background: #eee;
            border-bottom: 1px solid #ddd;
            font-weight: bold;
        }

        .invoice-box table tr.details td {
            padding-bottom: 20px;
        }

        .invoice-box table tr.item.last td {
            border-bottom: none;
        }

        .invoice-box table tr.total td:nth-child(2) {
            border-top: 2px solid #eee;
            font-weight: bold;
        }

        @media only screen and (max-width: 600px) {
            .invoice-box table tr.top table td {
                width: 100%;
                display: block;
                text-align: center;
            }

            .invoice-box table tr.information table td {
                width: 100%;
                display: block;
                text-align: center;
            }
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin-top: 20px;
            font-size: 16px;
            text-decoration: none;
            color: white;
            background-color: #007bff;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            text-align: center;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        .table-tagihan {
            border: 1px solid black;
            border-collapse: collapse;
        }

        .table-tagihan th {
            background: #eee;
            padding: 4px;
            border: 1px solid black;
        }

        .table-tagihan td {
            padding: 4px;
            border: 1px solid black;
        }
    </style>
</head>

<body>
    <div class="invoice-box">
        <table cellpadding="0" cellspacing="0">
            <tr>
                <td width="80">
                    @if (request('output') == 'pdf')
                        <img src="{{ public_path('assets/logo/logo-hanamulia.png') }}" alt="" width="70" />
                    @else
                        <img src="{{ asset('assets/logo/logo-hanamulia.png') }}" alt="" width="70">
                    @endif
                </td>
                <td style="text-align:left;vertical-align:middle;">
                    <div style="font-size: 20px;font-weight: bold">{{ settings()->get('app_name') }}</div>
                    <div>{{ settings()->get('app_address') }}</div>
                </td>
            </tr>
            <tr>
                <td colspan="3">
                    <hr>
                </td>
            </tr>
            <tr class="information">
                <td colspan="3">
                    <table>
                        <tr>
                            <td>
                                <b>Tahun Ajaran {{ getTahunAjaranFull() }}</b><br>
                                Nama Siswa : {{ $siswa->nama }} ({{ $siswa->nisn }})<br />
                                Kelas : {{ $siswa->kelas }}<br />
                                Nama Kelas : {{ $siswa->nama_kelas }}<br />
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <table width="100%" class="table-tagihan">
                        <tr class="heading">
                            <th width="1%" style="text-align: center">No</th>
                            <th style="text-align: start">Bulan</th>
                            <th style="text-align: center">Jumlah Tagihan</th>
                            <th style="text-align: center">Tanggal Bayar</th>
                            <th style="text-align: center">Paraf</th>
                            <th>Keterangan</th>
                        </tr>
                        @foreach ($kartuSpp as $item)
                            <tr class="item">
                                <td style="text-align: center">{{ $loop->iteration }}</td>
                                <td style="text-align: start">{{ $item['bulan'] . ' ' . $item['tahun'] }}</td>
                                <td style="text-align: end">{{ formatRupiah($item['total_tagihan']) }}</td>
                                <td style="text-align: end">{{ $item['tanggal_bayar'] }}</td>
                                <td style="text-align: center;">
                                    @if ($item['paraf'])
                                        @if (request('output') == 'pdf')
                                            <img src="{{ storage_path('app/' . $item['paraf']) }}" alt="TTD"
                                                width="70" />
                                        @else
                                            <img src="{{ \Storage::url($item['paraf']) }}" alt="TTD"
                                                width="70" />
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>&nbsp;</td>
                            </tr>
                        @endforeach
                    </table>

                </td>
            </tr>
            <tr>
                <td colspan="3">
                    <br>
                    Tangerang, {{ now()->translatedFormat('d F Y') }} <br>
                    Mengetahui, <br>
                    @if (request('output') == 'pdf')
                        <img src="{{ storage_path() . '/app/' . settings()->get('pj_ttd') }}" alt=""
                            width="70" />
                    @else
                        <img src="{{ \Storage::url(settings()->get('pj_ttd')) }}" width="130">
                    @endif
                    <div style="width: 200px;border-bottom: 1px solid black">
                        {{ settings()->get('pj_nama') }}</div>
                    <div>{{ settings()->get('pj_jabatan') }}</div>
                </td>
            </tr>
        </table>
        <br />
        <a class="btn" href="{{ url()->full() . '&output=pdf' }}">Download PDF</a>
        &nbsp;&nbsp;
        <a class="btn" href="#" onclick="window.print()">Cetak</a>
    </div>
</body>

</html>
