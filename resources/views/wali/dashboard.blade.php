@extends('layouts.dashboard.master', ['title' => 'Dashboard Wali Murid'])

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-xxl-10 mb-6 order-0">
                <div class="card">
                    <div class="d-flex align-items-start row">
                        <div class="col-sm-7">
                            <div class="card-body">
                                <h5 class="card-title text-primary mb-3">Selamat Data {{ Auth::user()->name }}</h5>
                                <p class="mb-4">
                                    Kamu mendapat <span
                                        class="fw-bold">{{ auth()->user()->unreadNotifications->count() }}</span>
                                    notifikasi yang belum kamu lihat. Klik tombol dibawah untuk melihat informasi
                                    pembayaran
                                </p>

                                <a href="{{ route('wali.tagihan.index') }}" class="btn btn-sm btn-outline-primary">Lihat
                                    Data
                                    Pembayaran</a>
                            </div>
                        </div>
                        <div class="col-sm-5 text-center text-sm-left">
                            <div class="card-body pb-0 px-0 px-md-6">
                                <img src="{{ asset('admin/assets/img/illustrations/man-with-laptop-light.png') }}"
                                    height="175" class="scaleX-n1-rtl" alt="View Badge User">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 order-1">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-12 mb-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="card-title d-flex align-items-start justify-content-between mb-4">
                                    <div class="avatar flex-shrink-0">
                                        <img src="{{ asset('admin/assets/img/icons/unicons/chart-success.png') }}"
                                            alt="chart success" class="rounded">
                                    </div>
                                </div>
                                <span class="mb-1 fw-semibold d-block">Total Data</span>
                                <h4 class="card-title mb-2">{{ auth()->user()->siswa->count() }} Anak</h4>
                                <small class="text-success fw-semibold">Peserta Didik</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- Kartu Spp --}}
        <div class="row">
            @foreach ($dataRekap as $item)
                <div class="col-md-6 col-lg-4 order-2 mb-6 mt-4">
                    <div class="card h-100">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5 class="card-title m-0 me-2">Kartu SPP :
                                <strong>{{ Str::words(strtoupper($item['siswa']['nama']), 1) }}</strong>
                            </h5>
                        </div>
                        <div class="card-body">
                            <a href="{{ route('kartuspp.index', [
                                'siswa_id' => $item['siswa']['id'],
                                'tahun' => date('Y'),
                            ]) }}"
                                target="blank"><i class="fa fa-file-pdf"></i> Kartu SPP</a>
                            <ul class="p-0 m-0">
                                <li
                                    class="list-group-item d-flex justify-content-between align-items-center list-group-item-secondary">
                                    <div class="d-flex w-100 flex-warp align-items-center justify-content-between gap-2">
                                        <div class="me-2">
                                            <h6 class="mb-0 text-black fw-bold">Bulan</h6>
                                        </div>
                                        <span class="text-black fw-bold">Status</span>
                                    </div>
                                </li>
                                @foreach ($item['dataTagihan'] as $itemTagihan)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <div
                                            class="d-flex w-100 flex-warp align-items center justify-content-between gap-2">
                                            <div class="me-2">
                                                <h6 class="mb-0">{{ $itemTagihan['bulan'] }}</h6>
                                            </div>
                                            @if ($itemTagihan['status_bayar_teks'] != null)
                                                <span
                                                    class="badge rounded-pill {{ $itemTagihan['status_bayar_teks'] == 'lunas' ? 'bg-success' : 'bg-danger' }}">
                                                    <a class="text-white"
                                                        href="{{ route('wali.tagihan.show', $itemTagihan['tagihan']->id) }}">{{ $itemTagihan['status_bayar_teks'] }}
                                                    </a>
                                                </span>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endforeach
            {{-- Kartu Spp --}}
            {{-- Notifikasi --}}
            <div class="col-md-6 col-lg-4 order-2 mb-6 mt-4">
                <div class="card h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title m-0 me-2">Notifikasi :
                            {{-- <strong>{{ strtoupper($item['siswa']['nama']) }}</strong> --}}
                        </h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            @foreach (auth()->user()->unreadNotifications->take(5) as $notification)
                                <li class="list-group-item list-group-item-action dropdown-notifications-item">
                                    <a href="{{ url($notification->data['url'] . '?id=' . $notification->id) }}">
                                        <div class="d-flex">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1">{{ $notification->data['title'] }}</h6>
                                                <small
                                                    class="mb-0">{{ ucwords($notification->data['messages']) }}</small>
                                                <small
                                                    class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                            </div>
                                            <div class="flex-shrink-0 dropdown-notifications-actions">
                                                <a href="javascript:void(0)" class="dropdown-notifications-read">
                                                    <span class="badge badge-dot"></span>
                                                </a>
                                                {!! Form::open(['route' => ['wali.notifikasi.update', $notification->id], 'method' => 'put']) !!}
                                                <button class=" btn dropdown-notifications-archive">
                                                    <span class="bx bx-x"></span>
                                                </button>
                                                {!! Form::close() !!}
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
