@extends('layouts.layouts')

@section('content')
    <section id="hero">
        <div class="container text-center text-white">
            <div class="hero-title" data-aos="fade-up">
                <div class="hero-text">Selamat Datang <br> Di
                    SDTQ Hana Mulia</div>
                <h4>Sekolah Tahfidzul Qur'an dengan Konsep Minimal juz 30</h4>
            </div>
        </div>
    </section>

    <section id="progres" style="margin-top: -30px">
        <div class="container col-xxl-9">
            <div class="row">
                <div class="col-lg-3 col-md-6 col mb-2" data-aos="flip-left">
                    <div class="bg-white rounded-3 shadow p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <p>Pendidikan <br> Berkualitas</p>
                        </div>
                        <img src="{{ asset('assets/logo/ic-book.png') }}" height="55" width="55" alt="">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col mb-2" data-aos="flip-left">
                    <div class="bg-white rounded-3 shadow p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <p>Pendidikan <br> Berakhlak</p>
                        </div>
                        <img src="{{ asset('assets/logo/ic-globe.png') }}" height="55" width="55" alt="">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col mb-2" data-aos="flip-left">
                    <div class="bg-white rounded-3 shadow p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <p>Pendidikan <br> Muamalah</p>
                        </div>
                        <img src="{{ asset('assets/logo/ic-neraca.png') }}" height="55" width="55" alt="">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col mb-2" data-aos="flip-left">
                    <div class="bg-white rounded-3 shadow p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <p>Pendidikan <br> Teknologi</p>
                        </div>
                        <img src="{{ asset('assets/logo/ic-komputer.png') }}" height="55" width="55" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- berita --}}
    <section id="berita" class="py-5">
        <div class="container">
            <div class="header-berita text-center">
                <h2 class="fw-bold">Berita Kegiatan SDTQ Hana Mulia</h2>
            </div>

            <div class="row py-5" data-aos="flip-up">
                @foreach ($artikels as $item)
                    <div class="col-lg-4">
                        <div class="card border-0 berita">
                            <img src="{{ asset('storage/artikel/' . $item->image) }}" class="img-fluid mb-3" alt="">
                            <div class="konten-berita">
                                <p class="mb-3 text-secondary">{{ $item->created_at }}</p>
                                <h4 class="fw-bold mb-3">{{ $item->judul }}</h4>
                                <p class="text-secondary">#sdtqhanamulia</p>
                                <a href="/detail/{{ $item->slug }}"
                                    class="text-decoration-none text-danger">Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="footer-berita text-center">
                <a href="/berita" class="btn btn-outline-danger">Berita Lainnya</a>
            </div>
        </div>
    </section>

    {{-- berita --}}


    {{-- join --}}
    <section id="join class="py-5" data-aos="flip-down">
        <div class="container py-5">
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
    {{-- join --}}

    {{-- video --}}
    {{-- <section id="video" class="py-5" data-aos="zoom-in">
        <div class="container py-5">
            <div class="text-center">
                <iframe width="560" height="315" src="https://www.youtube.com/embed/A927ale9-vI?si=JiGHXKyVE0rxPlwh"
                    title="YouTube video player" frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
        </div>
    </section> --}}
    {{-- video --}}

    <section id="video_youtube" class="py-5" data-aos="zoom-in">
        <div class="container" class="py-5">
            <div class="header-berita text-center">
                <h2 class="fw-bold">Video Kegiatan SDTQ Hana Mulia</h2>
            </div>

            <div class="row py-5">
                @foreach ($videos as $video)
                    <div class="col-lg-4">
                        <iframe width="100%" height="215" src="https://www.youtube.com/embed/{{ $video->youtube_code }}"
                            title="YouTube video player" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                @endforeach

            </div>

            <div class="footer-berita text-center">
                <a href="" class="btn btn-outline-danger">Video Lainnya</a>
            </div>
        </div>
    </section>

    {{-- Foto --}}
    <section id="foto" class="section-foto parallax py-3" data-aos="zoom-in-up">
        <div class="container py-3">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <div class="d-flex align-items-center">
                    <div class="stripe-putih me-2"></div>
                    <h5 class="fw-bold text-white">Foto Kegiatan</h5>
                </div>
                <div>
                    <a href="/foto" class="btn btn-outline-light">Foto Lainnya</a>
                </div>
            </div>

            <div class="row">
                @foreach ($photos as $photo)
                    <div class="col-lg-3 col-md-6 col-6">
                        <a class="image-link" href="{{ asset('storage/photo/' . $photo->image) }}">
                            <img src="{{ asset('storage/photo/' . $photo->image) }}" class="img-fluid" alt="">
                        </a>
                        <p class="text-center">{{ $photo->judul }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Foto --}}
@endsection
