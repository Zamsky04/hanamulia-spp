@extends('layouts.dashboard.master')

@section('content')
    <section id="user">
        <div class="main">
            <div class="container-xxl flex-grow-1 container-p-y">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h5 class="m-0 font-weight-bold text-primary">DATA SISWA</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="{{ config('app.table_style') }}">
                                <thead class="{{ config('app.thead_style') }}">
                                    <tr>
                                        <th width="1%">No</th>
                                        <th>Nama</th>
                                        <th>Kelas</th>
                                        <th>Nama Kelas</th>
                                        <th>Angkatan</th>
                                        <th>Biaya</th>
                                        <th>Kartu SPP</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($models as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <div>{{ $item->nama }}</div>
                                                <div>({{ $item->nisn }})</div>
                                            </td>
                                            <td>{{ $item->kelas }}</td>
                                            <td>{{ $item->nama_kelas }}</td>
                                            <td>{{ $item->angkatan }}</td>
                                            <td class="text-end">
                                                <a href="{{ route('wali.siswa.show', $item->id) }}">
                                                    {{ formatRupiah($item->biaya->children->sum('jumlah')) }}
                                                    <i class="fa fa-arrow-alt-circle-right"></i>
                                                </a>
                                            </td>
                                            <td>
                                                <a href="{{ route('kartuspp.index', [
                                                    'siswa_id' => $item->id,
                                                    'tahun' => date('Y'),
                                                ]) }}"
                                                    target="blank"><i class="fa fa-file-pdf"></i> Download</a>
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
