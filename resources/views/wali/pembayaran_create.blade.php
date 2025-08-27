@extends('layouts.dashboard.master')
@section('js')
    <script>
        $(document).ready(function() {
            $("#pilih_bank").change(function(e) {
                var bankId = $(this).find(":selected").val();
                window.location.href = "{!! $url !!}&bank_sekolah_id=" + bankId;
            });
            $("#check_bank").click(function() {
                if ($(this).is(':checked')) {
                    $("#form_bank_pengirim").fadeIn();
                    $("#pilihan_bank").fadeOut();
                } else {
                    $("#form_bank_pengirim").fadeOut();
                    $("#pilihan_bank").fadeIn();
                }
            });
            @if (count($listWaliBank) >= 1)
                $("#form_bank_pengirim").hide();
            @else
                //Baru Pertama Kali Bayar
                $("#form_bank_pengirim").show();
            @endif
        });
    </script>
@endsection

@section('content')
    <div class="main">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h5 class="m-0 font-weight-bold text-primary">KONFIRMASI PEMBAYARAN</h5>
                </div>
                <div class="card-body">
                    {!! Form::model($model, ['route' => $route, 'method' => $method, 'files' => true]) !!}
                    {!! Form::hidden('tagihan_id', request('tagihan_id'), []) !!}
                    <div style="padding: 10px;">
                        <div class="divider text">
                            <div class="divider-text fw-bold"><i class="fas fa-info-circle"></i> INFORMASI REKENING PENGIRIMM
                            </div>
                        </div>
                        @if (count($listWaliBank) >= 0)
                            {{-- Sudah Perna Bayar --}}
                            <div class="form-group" id="pilihan_bank">
                                <label for="wali_bank_id">Nama Bank Pengirim</label>
                                {!! Form::select('wali_bank_id', $listWaliBank, null, [
                                    'class' => 'form-control select2',
                                    'placeholder' => 'Pilih Nomor Rekening Pengirim',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('wali_bank_id') }}</span>
                            </div>
                            <div class="form-check mt-3">
                                {!! Form::checkbox('pilihan_bank', 1, false, ['class' => 'form-check-input', 'id' => 'check_bank']) !!}
                                <label for="check_bank" class="form-check-label">
                                    Saya punya Rekening Baru
                                </label>
                            </div>
                        @endif
                    </div>
                    <div style="padding: 10px;" id="form_bank_pengirim">
                        <div class="alert alert-dark" role="alert">
                            Informasi ini dibutuhkan agar admin sekolah dapat memverifikasi pembayaran yang dilakukan oleh
                            wali murid melalui Transfer Bank.
                        </div>
                        <div class="form-group">
                            <label for="nama_bank_pengirim">Nama Bank Pengirim</label>
                            {!! Form::select('bank_id', $listBank, null, [
                                'class' => 'form-control select2',
                                'id' => 'bank_id',
                                'placeholder' => 'Pilih Bank',
                            ]) !!}
                            <span class="text-danger">{{ $errors->first('bank_id') }}</span>
                        </div>

                        <div class="form-group mt-3">
                            <label for="nama_rekening">Nama Pemilik Rekening</label>
                            {!! Form::text('nama_rekening', null, [
                                'class' => 'form-control',
                                'id' => 'nama_rekening',
                                'placeholder' => 'Masukkan Nama Pemilik Rekening',
                            ]) !!}
                            <span class="text-danger">{{ $errors->first('nama_rekening') }}</span>
                        </div>

                        <div class="form-group mt-3">
                            <label for="nomor_rekening">Nomor Rekening</label>
                            {!! Form::text('nomor_rekening', null, [
                                'class' => 'form-control',
                                'id' => 'nomor_rekening',
                                'placeholder' => 'Masukkan Nomor Rekening',
                            ]) !!}
                            <span class="text-danger">{{ $errors->first('nomor_rekening') }}</span>
                        </div>

                        <div class="form-check mt-3">
                            {!! Form::checkbox('simpan_data_rekening', 1, true, [
                                'class' => 'form-check-input',
                                'id' => 'simpan_data_rekening',
                            ]) !!}
                            <label for="simpan_data_rekening" class="form-check-label">
                                Simpan data ini untuk pembayaran selanjutnya.
                            </label>
                        </div>

                    </div>
                    <div class="divider text">
                        <h6 class="divider-text fw-bold"><i class="fas fa-info-circle"></i> INFORMASI REKENING TUJUAN</h6>
                    </div>
                    <div style="padding: 10px;">
                        <div class="form-group">
                            <label for="bank_sekolah_id">Bank Tujuan Pembayaran</label>
                            {!! Form::select('bank_sekolah_id', $listBankSekolah, request('bank_sekolah_id'), [
                                'class' => 'form-control',
                                'placeholder' => 'Pilih Bank Tujuan Transfer',
                                'id' => 'pilih_bank',
                            ]) !!}
                            <span class="text-danger">{{ $errors->first('bank_sekolah_id') }}</span>
                        </div>
                        @if (request('bank_sekolah_id') != '')
                            <div class="alert alert-dark mt-2 mb-2">
                                <table width="100%">
                                    <tbody>
                                        <tr>
                                            <td width="15%">Bank Tujuan</td>
                                            <td>: {{ $bankYangDipilih->nama_bank }}</td>
                                        </tr>
                                        <tr>
                                            <td>Nomor Rekening</td>
                                            <td>: {{ $bankYangDipilih->nomor_rekening }}</td>
                                        </tr>
                                        <tr>
                                            <td>Atas Nama</td>
                                            <td>: {{ $bankYangDipilih->nama_rekening }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                    <div class="divider text">
                        <h6 class="divider-text fw-bold"><i class="fas fa-info-circle"></i> INFORMASI PEMBAYARAN</h6>
                    </div>
                    <div style="padding: 10px;">
                        <div class="form-group">
                            <label for="tanggal_bayar">Tanggal Bayar</label>
                            {!! Form::date('tanggal_bayar', $model->tanggal_bayar ?? date('Y-m-d'), ['class' => 'form-control']) !!}
                            <span class="text-danger">{{ $errors->first('tanggal_bayar') }}</span>
                        </div>
                        <div class="form-group mt-3">
                            <label for="jumlah_bayar">Jumlah yang dibayarkan</label>
                            {!! Form::text('jumlah_bayar', $tagihan->tagihanDetails->sum('jumlah_biaya'), [
                                'class' => 'form-control rupiah',
                            ]) !!}
                            <span class="text-danger">{{ $errors->first('jumlah_bayar') }}</span>
                        </div>
                        <div class="form-group mt-3">
                            <label for="bukti_bayar">Bukti Pembayaran
                                <span class="text-danger">(FIle harus jpg, jpeg, png. Ukuran file maksimal 2 MB)</span>
                            </label>
                            {!! Form::file('bukti_bayar', ['class' => 'form-control', 'accept' => 'image/*']) !!}
                            <span class="text-danger">{{ $errors->first('bukti_bayar') }}</span>
                        </div>
                    </div>
                    {!! Form::submit('Simpan', ['class' => 'btn btn-primary mt-3']) !!}
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
@endsection
