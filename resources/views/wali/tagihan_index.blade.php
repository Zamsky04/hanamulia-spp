@extends('layouts.dashboard.master')

@section('content')
    <section id="user">
        <div class="main">
            <div class="container-xxl flex-grow-1 container-p-y">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h5 class="m-0 font-weight-bold text-primary">DATA TAGIHAN SPP</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="{{ config('app.table_style') }}">
                                <thead class="{{ config('app.thead_style') }}">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Kelas</th>
                                        <th>Nama Kelas</th>
                                        <th>Tanggal Tagihan</th>
                                        <th>Status Pembayaran</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($tagihan as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->siswa->nama }}</td>
                                            <td>{{ $item->siswa->kelas }}</td>
                                            <td>{{ $item->siswa->nama_kelas }}</td>
                                            <td>{{ $item->tanggal_tagihan->translatedFormat('d F Y') }}</td>
                                            <td>
                                                @if ($item->pembayaran->count() >= 1)
                                                    <a href="{{ route('wali.pembayaran.show', $item->pembayaran->first()->id) }}"
                                                        class="btn btn-success btn-sm">
                                                        {{ $item->pembayaran->first()->tanggal_konfirmasi == null ? 'Belum dikonfirmasi' : 'Sudah dibayar' }}
                                                    </a>
                                                @else
                                                    {{ $item->getStatusTagihanWali() }}
                                                @endif
                                            </td>
                                            <td>
                                                @if ($item->status == 'baru' || $item->status == 'angsur')
                                                    <a class="btn btn-primary btn-sm"
                                                        href="{{ route('wali.tagihan.show', $item->id) }}">Lakukan
                                                        Pembayaran</a>
                                                @else
                                                    <a class="btn btn-success btn-sm"
                                                        href="{{ route('wali.tagihan.show', $item->id) }}">Pembayar Sudah
                                                        Lunas</a>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4">Data Tidak ada</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
