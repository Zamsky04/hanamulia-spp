@extends('layouts.layouts')

@section('content')
    {{-- Foto --}}
    <section id="foto" class="py-5" style="margin-top: 100px">
        <div class="container">
            <div class="header-berita text-center">
                <h2 class="fw-bold">Foto Kegiatan SDTQ Hana Mulia</h2>
            </div>

            <div class="row py-5" data-aos="zoom-in-up">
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
