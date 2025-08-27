@extends('layouts.dashboard.master', ['title' => 'Pengaturan Sekolah'])

@section('content')
    <section id="user">
        <div class="main">
            <div class="container-xxl flex-grow-1 container-p-y">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h5 class="card-header">PENGATURAN SEKOLAH</h5>
                    </div>
                    <div class="card-body">
                        {!! Form::open([
                            'route' => 'setting.store',
                            'method' => 'POST',
                            'files' => true,
                        ]) !!}
                        <h5>Pengaturan Sekolah</h5>
                        <div class="form-group mt-3">
                            <label for="app_logo">Logo Sekolah (format:jpg, png, ukuran file maks 5MB)</label>
                            {!! Form::file('app_logo', ['class' => 'form-control']) !!}
                            <span class="text-danger">{{ $errors->first('app_logo') }}</span>
                            <img src="{{ \Storage::url(settings()->get('app_logo')) }}" width="200">
                        </div>
                        <div class="form-group">
                            <label for="app_name">Nama Sekolah</label>
                            {!! Form::text('app_name', old('app_name', settings()->get('app_name')), ['class' => 'form-control', 'autofocus']) !!}
                            <span class="text-danger">{{ $errors->first('app_name') }}</span>
                        </div>
                        <div class="form-group mt-3">
                            <label for="app_email">Email Sekolah</label>
                            {!! Form::text('app_email', old('app_email', settings()->get('app_email')), ['class' => 'form-control']) !!}
                            <span class="text-danger">{{ $errors->first('app_email') }}</span>
                        </div>
                        <div class="form-group mt-3">
                            <label for="app_phone">Nomor Resmi Sekolah</label>
                            {!! Form::text('app_phone', old('app_phone', settings()->get('app_phone')), ['class' => 'form-control']) !!}
                            <span class="text-danger">{{ $errors->first('app_phone') }}</span>
                        </div>
                        <div class="form-group mt-3">
                            <label for="app_address">Alamat Sekolah</label>
                            {!! Form::textarea('app_address', old('app_address', settings()->get('app_address')), [
                                'class' => 'form-control',
                                'rows' => '3',
                            ]) !!}
                            <span class="text-danger">{{ $errors->first('app_address') }}</span>
                        </div>
                        <hr>
                        <h5>Pengaturan Penanggung Jawab atau Bendahara</h5>
                        <div class="alert alert-info" role="alert">
                            Data Penanggung Jawab yang di input di form ini akan tampil di Kwitansi, Invoice dan Kartu SPP
                        </div>
                        <div class="form-group mt-3">
                            <label for="pj_nama">Nama Penanggung Jawab (ex:nama bendahara)</label>
                            {!! Form::text('pj_nama', old('pj_nama', settings()->get('pj_nama')), ['class' => 'form-control']) !!}
                            <span class="text-danger">{{ $errors->first('pj_nama') }}</span>
                        </div>
                        <div class="form-group mt-3">
                            <label for="pj_jabatan">Nama Jabatan (ex:bendahara)</label>
                            {!! Form::text('pj_jabatan', old('pj_jabatan', settings()->get('pj_jabatan')), ['class' => 'form-control']) !!}
                            <span class="text-danger">{{ $errors->first('pj_jabatan') }}</span>
                        </div>
                        <div class="form-group mt-3">
                            <label for="pj_ttd">Upload Tanda Tangan (format:jpg, png, ukuran file maks 5MB)</label>
                            {!! Form::file('pj_ttd', ['class' => 'form-control']) !!}
                            <span class="text-danger">{{ $errors->first('pj_ttd') }}</span>
                            <img src="{{ \Storage::url(settings()->get('pj_ttd')) }}" width="200">
                        </div>
                        <hr>
                        <h5>Pengaturan Sekolah</h5>
                        <div class="form-group mt-3">
                            <label for="app_pagination">Data Per Halaman</label>
                            {!! Form::number('app_pagination', settings()->get('app_pagination'), ['class' => 'form-control']) !!}
                            <span class="text-danger">{{ $errors->first('app_pagination') }}</span>
                        </div>
                        {!! Form::submit('UPDATE', ['class' => 'btn btn-primary mt-3']) !!}
                        {!! Form::close() !!}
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
                text: "Mau dihapus data biaya ini?",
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
