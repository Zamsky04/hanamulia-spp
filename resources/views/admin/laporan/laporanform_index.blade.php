@extends('layouts.dashboard.master')

@section('content')
    <div class="main">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h5 class="m-0 font-weight-bold text-primary">Form Laporan</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <h4>Laporan Tagihan</h4>
                                    @include('admin.laporan.laporanform_tagihan')
                                </div>
                            </div>
                            <hr>
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <h4>Laporan Pembayaran</h4>
                                    @include('admin.laporan.laporanform_pembayaran')
                                </div>
                            </div>
                            <hr>
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <h4>Laporan Rekap Pembayaran</h4>
                                    @include('admin.laporan.laporanform_rekappembayaran')
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
