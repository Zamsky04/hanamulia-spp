@extends('layouts.layouts')

@section('content')
    <section id="profil" style="margin-top: 100px" class="py-5" data-aos="zoom-in">
        <div class="container py-5">
            <div class="header-berita text-center">
                <h2 class="fw-bold">Profile Sekolah</h2>
            </div>
            <div class="row d-flex align-items-center">
                <div class="col-lg-6">
                    <img src="{{ asset('assets/image/il-join.png') }}" class="img-fluid" alt="">
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center nb-3">
                        <div class="stripe me-2"></div>
                        <h5>Daftar Siswa</h5>
                    </div>
                    <h1 class="fw-bold nb-2">Gabung bersama kami, wujudkan generasi Hafiz Qur'an</h1>
                    <p class="nb-3">
                        SDTQ Hana Mulia merupakan sekolah di Tangerang, dengan meluluskan siswanya menjadi
                        Hafidz/Hafidzoh Qur'an
                    </p>
                    <button class="btn btn-outline-danger">Register</button>
                </div>
            </div>
        </div>
    </section>
@endsection
