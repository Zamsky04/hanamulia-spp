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
                                </div>
                                <div class="card-body pt-4">
                                    <form id="formAccountSettings">
                                        <div class="row g-6">
                                            <div class="col-md-6">
                                                <label for="name" class="form-label">Nama</label>
                                                <input class="form-control" type="text" id="name" name="name"
                                                    value="{{ $model->name }}" autofocus>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="email" class="form-label">Email</label>
                                                <input class="form-control" type="text" id="email" name="email"
                                                    value="{{ $model->email }}">
                                            </div>
                                            <div class="col-md-6 mt-3">
                                                <label for="nohp" class="form-label">Nomor HP</label>
                                                <input class="form-control" type="text" id="nohp" name="nohp"
                                                    value="{{ $model->nohp }}">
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
                                        </div>
                                    </form>
                                </div>
                                <!-- /Account -->
                            </div>
                        </div>
                    </div>
                    {{-- Tambah Data Anak --}}
                    <div class="card-header py-3">
                        <h5 class="m-0 font-weight-bold text-primary">Tambah Data Anak</h5>
                        {!! Form::open(['route' => 'walisiswa.store', 'method' => 'POST']) !!}
                        {!! Form::hidden('wali_id', $model->id, []) !!}

                        <div class="form-group mt-3">
                            <label for="siswa_id">Pilih Data Siswa</label>
                            {!! Form::select('siswa_id', $siswa, null, ['class' => 'form-control select2', 'id' => 'siswa_id']) !!}
                            <span class="text-danger">{{ $errors->first('siswa_id') }}</span>
                        </div>

                        {!! Form::submit('Simpan', ['class' => 'btn btn-primary my-2']) !!}
                        {!! Form::close() !!}

                    </div>
                    {{-- Data Anak --}}
                    <div class="card-header py-3">
                        <h5 class="m-0 font-weight-bold text-primary">Data Anak</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <div class="card-mb-6">
                                <table class="table table-light table-bordered">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>NISN</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($model->siswa as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item->nama }}</td>
                                                <td>{{ $item->nisn }}</td>
                                                <td>
                                                    {!! Form::open([
                                                        'route' => ['walisiswa.update', $item->id],
                                                        'method' => 'PUT',
                                                        'class' => 'delete-form',
                                                        'id' => 'delete-form-' . $item->id,
                                                    ]) !!}
                                                    {!! Form::button('<i class="fa fa-trash"></i> Hapus', [
                                                        'class' => 'btn btn-danger btn-sm delete-btn',
                                                        'data-id' => $item->id,
                                                    ]) !!}
                                                    {!! Form::close() !!}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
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
