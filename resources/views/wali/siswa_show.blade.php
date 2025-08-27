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
                            <div class="card mb-6">
                                <!-- Account -->
                                <div class="card-body">
                                    <div class="d-flex align-items-start align-items-sm-center gap-6 pb-4 border-bottom">
                                        <img src="{{ \Storage::url($model->foto) }}"
                                            class="d-block w-px-100 h-px-100 rounded">
                                    </div>
                                </div>
                                <div class="card-body pt-4">
                                    <form id="formAccountSettings">
                                        <div class="row g-6">
                                            <div class="col-md-6">
                                                <label for="nama" class="form-label">Nama</label>
                                                <input class="form-control" type="text" id="nama" name="nama"
                                                    value="{{ $model->nama }}" autofocus>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="nisn" class="form-label">NISN</label>
                                                <input class="form-control" type="text" name="nisn" id="nisn"
                                                    value="{{ $model->nisn }}">
                                            </div>
                                            <div class="col-md-6 mt-3">
                                                <label for="nama_kelas" class="form-label">Nama Kelas</label>
                                                <input class="form-control" type="text" id="nama_kelas" name="nama_kelas"
                                                    value="{{ $model->nama_kelas }}">
                                            </div>
                                            <div class="col-md-6 mt-3">
                                                <label for="kelas" class="form-label">Kelas</label>
                                                <input class="form-control" type="text" id="kelas" name="kelas"
                                                    value="{{ $model->kelas }}">
                                            </div>
                                            <div class="col-md-6 mt-3">
                                                <label for="angkatan" class="form-label">Angkatan</label>
                                                <input class="form-control" type="text" id="angkatan" name="angkatan"
                                                    value="{{ $model->angkatan }}">
                                            </div>
                                            <div class="col-md-6 mt-3">
                                                <label for="created_at" class="form-label">Tanggal Dibuat</label>
                                                <input class="form-control" type="text" id="created_at" name="created_at"
                                                    value="{{ $model->created_at->format('d-m-Y H:i') }}" readonly>
                                            </div>
                                            <div class="col-md-6 mt-3">
                                                <label for="updated_at" class="form-label">Tanggal Diperbarui</label>
                                                <input class="form-control" type="text" id="updated_at" name="updated_at"
                                                    value="{{ $model->updated_at->format('d-m-Y H:i') }}" readonly>
                                            </div>
                                            <div class="col-md-6 mt-3">
                                                <label for="status " class="form-label">Status Siswa</label>
                                                <input class="form-control" type="text" id="status " name="status "
                                                    value="{{ $model->status }}" readonly>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <a href="{{ route('kartuspp.index', [
                                    'siswa_id' => $model->id,
                                    'tahun' => date('Y'),
                                ]) }}"
                                    target="blank"><i class="fa fa-file-pdf"></i> Download Kartu SPP</a>
                                <!-- /Account -->
                                <h6 class="card-header mt-1">TAGIHAN SPP</h6>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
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
                                                        {{ formatRupiah($model->biaya->total_tagihan) }}</td>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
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
