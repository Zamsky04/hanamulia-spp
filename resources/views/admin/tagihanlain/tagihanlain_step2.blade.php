@extends('layouts.dashboard.master')

@section('js')
    <script>
        $(document).ready(function() {
            $("#checkAll").change(function() {
                $("input:checkbox").prop('checked', $(this).prop("checked"));
            })
        });
    </script>
@endsection

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="bs-stepper wizard-modern wizard-modern-example mt-2">
            @include('admin.tagihanlain.tagihanlain_stepheader')
            <div class="bs-stepper-content">
                <!-- Account Details -->
                <div id="account-details-modern" class="content active dstepper-block">
                    <div class="content-header mb-3">
                        <h6 class="mb-0">Cari Data Siswa</h6>
                        <small>Cari Data Siswa berdasarkan:</small>
                    </div>
                    {!! Form::open([
                        'url' => request()->fullUrl(),
                        'method' => 'GET',
                    ]) !!}
                    {!! Form::hidden('step', 2, []) !!}
                    {!! Form::hidden('tagihan_untuk', request('tagihan_untuk'), []) !!}
                    <div class="g-3">
                        <div class="form-group mt-3">
                            <label for="nama">Nama</label>
                            {!! Form::text('nama', request('nama'), [
                                'class' => 'form-control',
                                'autofocus',
                                'placeholder' => 'Cari Berdasarkan Nama',
                            ]) !!}
                            <span class="text-danger">{{ $errors->first('nama') }}</span>
                        </div>
                        <div class="form-group mt-3">
                            <label for="nama_kelas">Nama Kelas</label>
                            {!! Form::select('nama_kelas', getNamaKelas(), request('nama_kelas'), [
                                'class' => 'form-control',
                                'placeholder' => 'Pilih Nama Kelas',
                            ]) !!}
                            <span class="text-danger">{{ $errors->first('nama_kelas') }}</span>
                        </div>
                        <div class="form-group mt-3">
                            <label for="kelas">Kelas</label>
                            {!! Form::select('kelas', getKelas(), request('kelas'), [
                                'class' => 'form-control',
                                'placeholder' => 'Pilih Kelas',
                            ]) !!}
                            <span class="text-danger">{{ $errors->first('kelas') }}</span>
                        </div>
                        <div class="form-group mt-3">
                            <label for="angkatan">Angkatan</label>
                            {!! Form::selectRange('angkatan', 2021, date('Y'), request('angkatan'), [
                                'class' => 'form-control',
                                'placeholder' => 'Pilih Angkatan',
                            ]) !!}
                            <span class="text-danger">{{ $errors->first('angkatan') }}</span>
                        </div>
                        <input type="submit" class="btn btn-primary mb-3 mt-3" value="Cari Data" name="cari">
                        <hr>
                        {!! Form::close() !!}
                        @if (Session::has('data_siswa'))
                            <h5>DATA SISWA YANG AKAN DITAGIH: {{ Session::get('data_siswa')->count() }}</h5>
                            <ul>
                                @foreach (Session::get('data_siswa') as $item)
                                    <li>
                                        <a
                                            href="{{ route('tagihanlainstep2.delete', [
                                                'id' => $item->id,
                                                'action' => 'delete',
                                            ]) }}">x
                                        </a>
                                        <span class="badge bg-secondary">
                                            ({{ $item->nisn }})
                                            {{ $item->nama }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                            <a href="{{ route('tagihanlainstep2.delete', ['action' => 'deleteall']) }}">Hapus Semua</a>
                        @endif
                        <hr>
                        @if (request()->filled('cari'))
                            <h5>PILIH DATA SISWA</h5>
                            {!! Form::open([
                                'route' => 'tagihanlainstep2.store',
                                'method' => 'POST',
                            ]) !!}
                            <div class="table-responsive mt-3">
                                <table class="{{ config('app.table_style') }}">
                                    <thead class="{{ config('app.thead_style') }}">
                                        <tr>
                                            <th width="1%">
                                                <input type="checkbox" id="checkAll">
                                            </th>
                                            <th>Wali Murid</th>
                                            <th>Nama</th>
                                            <th>Nama Kelas</th>
                                            <th>Kelas</th>
                                            <th>Angkatan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($siswa as $item)
                                            <tr>
                                                <td>
                                                    {!! Form::checkbox('siswa_id[]', $item->id, $item->checked, []) !!}
                                                </td>
                                                <td>{{ $item->wali->name ?? 'Belum ada Wali Murid' }}</td>
                                                <td>{{ $item->nama }} ({{ $item->nisn }})</td>
                                                <td>{{ $item->nama_kelas }}</td>
                                                <td>{{ $item->kelas }}</td>
                                                <td>{{ $item->angkatan }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4">Data Tidak ada</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                <input type="submit" class="btn btn-primary mt-3 mb-3" value="Pilih Siswa">
                            </div>
                            {!! Form::close() !!}
                        @endif
                        <div class="alert alert-secondary" role="alert">
                            Silahkan pilih siswa yang akan ditagih, klik tombol Pilih Siswa untuk menyimpan data, jika sudah
                            selesai klik tombol Next
                        </div>
                        <div class="col-12 d-flex justify-content-between">
                            <a href="{{ route('tagihanlainstep.create', ['step' => 1]) }}"
                                class="btn btn-secondary btn-prev">
                                <i class="bx bx-left-arrow-alt bx-sm ms-sm-n2 me-sm-2"></i>
                                <span class="align-middle d-sm-inline-block d-none">Previous</span>
                            </a>
                            <a href="{{ route('tagihanlainstep.create', ['step' => 3]) }}"
                                class="btn btn-primary btn-next">
                                <span class="align-middle d-sm-inline-block d-none me-sm-2">Next</span>
                                <i class="bx bx-chevron-right bx-sm me-sm-n2"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
