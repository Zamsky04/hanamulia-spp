@extends('layouts.dashboard.master')


@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="bs-stepper wizard-modern wizard-modern-example mt-2">
            @include('admin.tagihanlain.tagihanlain_stepheader')
            <div class="bs-stepper-content">
                <!-- Account Details -->
                <div id="account-details-modern" class="content active dstepper-block">
                    <div class="content-header mb-4">
                        @if (session('tagihan_untuk') == 'semua')
                            <h6 class="mb-0">Tagihan Untuk Semua Siswa</h6>
                        @else
                            <h6 class="mb-0">Tagihan Untuk {{ Session::get('data_siswa')->count() }} Siswa</h6>
                        @endif
                        <small>Pilih Biaya yang akan ditagihkan</small>
                    </div>
                    {!! Form::open([
                        'route' => ['tagihanlainstep.create'],
                        'method' => 'GET',
                    ]) !!}
                    {!! Form::hidden('step', 4, []) !!}
                    <div class="row g-6">
                        <div class="form-group">
                            <label for="biaya_id">Pilih Biaya atau <a href="{{ route('biaya.create') }}" target="blank">Buat
                                    Baru</a>
                            </label>
                            {!! Form::select('biaya_id', $biayaList, null, [
                                'class' => 'form-control',
                            ]) !!}
                        </div>
                        <div class="alert alert-secondary mt-3" role="alert">
                            Jika anda menambahkan biaya baru, silahkan klik tombom berikut untuk merefresh halaman ini.<a
                                href="">Refresh</a>
                        </div>
                        <div class="col-12 d-flex justify-content-between mt-3">
                            <a href="{{ route('tagihanlainstep.create', ['step' => 2]) }}"
                                class="btn btn-label-secondary btn-prev">
                                <i class="bx bx-left-arrow-alt bx-sm ms-sm-n2 me-sm-2"></i>
                                <span class="align-middle d-sm-inline-block d-none">Previous</span>
                            </a>
                            <button class="btn btn-primary btn-next" type="submit"">
                                <span class="align-middle d-sm-inline-block d-none me-sm-2">Next</span>
                                <i class="bx bx-chevron-right bx-sm me-sm-n2"></i>
                            </button>
                        </div>
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
@endsection
