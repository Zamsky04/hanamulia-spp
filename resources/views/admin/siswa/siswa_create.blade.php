@extends('layouts.dashboard.master')

@section('content')
    <section id="user">
        <div class="main">
            <div class="container-xxl flex-grow-1 container-p-y">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h5 class="card-header">{{ $title }}</h5>
                    </div>
                    <div class="card-body">
                        {!! Form::model($model, [
                            'route' => $route,
                            'method' => $method,
                            'files' => true,
                        ]) !!}
                        <div class="form-group">
                            <label for="wali_id">Wali Murid (optional)</label>
                            {!! Form::select('wali_id', $wali, null, [
                                'class' => 'form-control select2',
                                'placeholder' => 'Pilih Wali Murid',
                            ]) !!}
                            <span class="text-danger">{{ $errors->first('wali_id') }}</span>
                        </div>
                        <div class="form-group mt-3">
                            <label for="nama">Nama</label>
                            {!! Form::text('nama', null, ['class' => 'form-control', 'autofocus']) !!}
                            <span class="text-danger">{{ $errors->first('nama') }}</span>
                        </div>
                        <div class="form-group mt-3">
                            <label for="biaya_id">Biaya SPP</label>
                            {!! Form::select('biaya_id', $listBiaya, null, ['class' => 'form-control']) !!}
                            <span class="text-danger">{{ $errors->first('biaya_id') }}</span>
                        </div>
                        <div class="form-group mt-3">
                            <label for="nisn">NISN</label>
                            {!! Form::text('nisn', null, ['class' => 'form-control']) !!}
                            <span class="text-danger">{{ $errors->first('nisn') }}</span>
                        </div>
                        <div class="form-group mt-3">
                            <label for="tanggal_lahir">Tanggal Lahir</label>
                            {!! Form::date('tanggal_lahir', null, ['class' => 'form-control']) !!}
                            <span class="text-danger">{{ $errors->first('tanggal_lahir') }}</span>
                        </div>
                        <div class="form-group mt-3">
                            <label for="alamat">alamat</label>
                            {!! Form::textarea('alamat', null, ['class' => 'form-control', 'rows' => '3']) !!}
                            <span class="text-danger">{{ $errors->first('nisn') }}</span>
                        </div>
                        <div class="form-group mt-3">
                            <label for="nama_kelas">Nama Kelas</label>
                            {!! Form::select('nama_kelas', getNamaKelas(), null, [
                                'class' => 'form-control',
                                'placeholder' => 'Pilih Nama Kelas',
                            ]) !!}
                            <span class="text-danger">{{ $errors->first('nama_kelas') }}</span>
                        </div>
                        <div class="form-group mt-3">
                            <label for="kelas">Kelas</label>
                            {!! Form::select('kelas', getKelas(), null, ['class' => 'form-control']) !!}
                            <span class="text-danger">{{ $errors->first('kelas') }}</span>
                        </div>
                        <div class="form-group mt-3">
                            <label for="angkatan">Angkatan</label>
                            {!! Form::selectRange('angkatan', 2021, date('Y'), null, ['class' => 'form-control']) !!}
                            <span class="text-danger">{{ $errors->first('angkatan') }}</span>
                        </div>
                        @if ($model->foto !== null)
                            <div class="m-3">
                                <img src="{{ \Storage::url($model->foto) }}" alt="" width="200"
                                    class="img-thumbnail">
                            </div>
                        @endif
                        <div class="form-group mt-3">
                            <label for="foto">Foto <b>(Format: jpg, jpeg, png, Ukuran max: 2MB)</b></label>
                            {!! Form::file('foto', ['class' => 'form-control', 'accept' => 'image/*']) !!}
                            <span class="text-danger">{{ $errors->first('foto') }}</span>
                        </div>
                        {!! Form::submit($button, ['class' => 'btn btn-primary mt-3']) !!}
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
