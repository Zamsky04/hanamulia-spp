@extends('layouts.dashboard.master')

@section('js')
    <script>
        $(document).ready(function() {
            $("#loading-spinner").hide();
        });
    </script>
@endsection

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
                            'id' => 'form-ajax',
                        ]) !!}
                        <div class="formgroup mt-3">
                            <label for="tanggal_tagihan">Tanggal Tagihan</label>
                            {!! Form::date('tanggal_tagihan', $model->tanggal_tagihan ?? date('Y-m-d'), ['class' => 'form-control']) !!}
                            <span class="text-danger">{{ $errors->first('tanggal_tagihan') }}</span>
                        </div>
                        <div class="formgroup mt-3">
                            <label for="tanggal_jatuh_tempo">Tanggal Jatuh Tempo</label>
                            {!! Form::date('tanggal_jatuh_tempo', $model->tanggal_jatuh_tempo ?? date('Y-m-d'), ['class' => 'form-control']) !!}
                            <span class="text-danger">{{ $errors->first('tanggal_jatuh_tempo') }}</span>
                        </div>
                        <div class="formgroup mt-3">
                            <label for="keterangan">Keterangan</label>
                            {!! Form::textarea('keterangan', null, ['class' => 'form-control', 'rows' => '3']) !!}
                            <span class="text-danger">{{ $errors->first('keterangan') }}</span>
                        </div>
                        <button class="btn btn-primary mt-3" type="submit">
                            <span id="loading-spinner" class="spinner-border spinner-border-sm" role="status"
                                aria-hidden="true"></span>
                            {{ $button }}
                        </button>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
