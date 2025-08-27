@extends('layouts.dashboard.master')

@section('content')
    <section id="user">
        <div class="main">
            <div class="container-xxl flex-grow-1 container-p-y">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h5 class="m-0 font-weight-bold text-primary">{{ $title }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <td rowspan="10" class="align-top" width="100">
                                            <img src="{{ \Storage::url($model->foto ?? 'images/no-image.jpg') }}"
                                                width="120">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="15%">Status Siswa</td>
                                        <td>:
                                            <span
                                                class="badge {{ $model->status == 'aktif' ? 'bg-success' : 'bg-danger' }}">
                                                {{ $model->status }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Nama</td>
                                        <td>: {{ $model->nama }}</td>
                                    </tr>
                                    <tr>
                                        <td>NISN</td>
                                        <td>: {{ $model->nisn }}</td>
                                    </tr>
                                    <tr>
                                        <td>Nama Kelas</td>
                                        <td>: {{ $model->nama_kelas }}</td>
                                    </tr>
                                    <tr>
                                        <td>Kelas</td>
                                        <td>: {{ $model->kelas }}</td>
                                    </tr>
                                    <tr>
                                        <td>Angkatan</td>
                                        <td>: {{ $model->angkatan }}</td>
                                    </tr>
                                </thead>
                            </table>
                            <h6 class="mt-3">TAGIHAN SPP</h6>
                            <div class="col-md-5">
                                <table class="table table-bordered table-sm">
                                    <thead class="{{ config('app.thead_style') }}">
                                        <tr>
                                            <th>No</th>
                                            <th>Item Tagihan</th>
                                            <th class="text-end">Jumlah Tagihan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($model->biaya->children as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item->nama }}</td>
                                                <td class="text-end">{{ formatRupiah($item->jumlah) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <td colspan="2" class="text-center fw-bold">Total Tagihan</td>
                                        <td class="text-end fw-bold">
                                            {{ formatRupiah($model->biaya->children->sum('jumlah')) }}</td>
                                    </tfoot>
                                </table>
                                <div class="col-md-12">
                                    @if ($model->status == 'aktif')
                                        <a href="{{ route('status.update', ['model' => 'siswa', 'id' => $model->id, 'status' => 'lulus']) }}"
                                            class="btn btn-success btn-sm mt-3">
                                            Tandai sebagai Lulus
                                        </a>
                                        <a href="{{ route('status.update', ['model' => 'siswa', 'id' => $model->id, 'status' => 'mengundurkan diri']) }}"
                                            class="btn btn-warning btn-sm mt-3">
                                            Tandai sebagai Mengundurkan Diri
                                        </a>
                                    @else
                                        <a href="{{ route('status.update', ['model' => 'siswa', 'id' => $model->id, 'status' => 'aktif']) }}"
                                            class="btn btn-info btn-sm mt-3">
                                            Aktifkan Siswa Ini
                                        </a>
                                    @endif
                                </div>
                            </div>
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
