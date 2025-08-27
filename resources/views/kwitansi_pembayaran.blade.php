<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <title>Kwitansi | SDTQ Hana Mulia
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
            vertical-align: top;
        }

        .invoice-box table tr td:nth-child(2) {
            text-align: left;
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

        .invoice-box table tr.item td {
            border-bottom: 1px solid #eee;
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

        table tr td {
            border-bottom: 1px solid black;
        }
    </style>
</head>

<body>
    <div class="invoice-box">
        <table cellpadding="0" cellspacing="0">
            <tr>
                <td width="20%">No.</td>
                <td>: #{{ $pembayaran->id }}</td>
            </tr>
            <tr>
                <td>Telah terima dari</td>
                <td>: {{ $pembayaran->tagihan->siswa->nama }}</td>
            </tr>
            <tr>
                <td>Uang Sejumlah</td>
                <td>: <i>{{ ucwords(terbilang($pembayaran->jumlah_bayar)) }} Rupiah</i></td>
            </tr>
            <tr>
                <td>Untuk Pembayaran</td>
                <td>: SPP {{ $pembayaran->tagihan->tanggal_tagihan->translatedFormat('F Y') }}</td>
            </tr>
            <tr>
                <td colspan="2"></td>
            </tr>
            <tr>
                <td colspan="2"></td>
            </tr>
            <tr>
                <td colspan="2">
                    <br><br>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <table width="100%">
                        <tr>
                            <td colspan="2" style="vertical-align: bottom;" width="400">
                                <div style="background: #eee;width: 100px;padding: 10px;font-weight: bold">
                                    {{ formatRupiah($pembayaran->jumlah_bayar) }}
                                </div>
                            </td>
                            <td>
                                Tangerang, {{ $pembayaran->tanggal_bayar->translatedFormat('d F Y') }} <br>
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
                </td>
            </tr>

        </table>
        <br />
        <a class="btn" href="{{ url()->current() . '?output=pdf' }}">Download PDF</a>
        &nbsp;&nbsp;
        <a class="btn" href="#" onclick="window.print()">Cetak</a>
    </div>
</body>

</html>
