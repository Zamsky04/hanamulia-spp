{!! Form::open(['route' => 'laporantagihan.index', 'method' => 'GET', 'target' => 'blank']) !!}
<div class="row gx-2">
    <div class="col-md-2 col-sm-12">
        <label for="nama_kelas">Nama Kelas</label>
        {!! Form::select('nama_kelas', getNamaKelas(), null, [
            'class' => 'form-control',
            'placeholder' => 'Pilih Nama Kelas',
        ]) !!}
        <span class="text-danger">{{ $errors->first('nama_kelas') }}</span>
    </div>
    <div class="col-md-2 col-sm-12">
        <label for="kelas">Kelas</label>
        {!! Form::select('kelas', getKelas(), null, ['class' => 'form-control', 'placeholder' => 'Pilih Kelas']) !!}
        <span class="text-danger">{{ $errors->first('kelas') }}</span>
    </div>
    <div class="col-md-2 col-sm-12">
        <label for="status">Status Tagihan</label>
        {!! Form::select(
            'status',
            [
                '' => 'Pilih Status',
                'lunas' => 'Lunas',
                'baru' => 'Baru',
                'angsur' => 'Angsur',
            ],
            request('status'),
            ['class' => 'form-control'],
        ) !!}
    </div>
    <div class="col-md-2 col-sm-12">
        <label for="bulan">Bulan</label>
        {!! Form::selectMonth('bulan', request('bulan'), ['class' => 'form-control', 'placeholder' => 'Pilih Bulan']) !!}
    </div>
    <div class="col-md-2 col-sm-12">
        <label for="tahun">Tahun</label>
        {!! Form::selectRange('tahun', 2021, date('Y'), request('tahun'), ['class' => 'form-control']) !!}
    </div>
    <div class="col-md-2 col-sm-12 mt-4">
        <button class="btn btn-primary" type="submit">Tampil</button>
    </div>
</div>
{!! Form::close() !!}
