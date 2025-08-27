@extends('layouts.layouts')

@section('content')
    <section id="kontak" style="margin-top: 100px" class="py-5" data-aos="zoom-in">
        <div class="container py-5">
            <h1 class="mt-4">Kontak Kami - SDTQ Hana Mulia</h1>
            <div class="mb-3">
                <label for="nama_sekolah" class="form-label">Nama Sekolah</label>
                <input type="text" class="form-control" id="nama_sekolah" name="nama_sekolah"
                    value="{{ $kontak->nama_sekolah ?? '' }}" required>
            </div>
            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea class="form-control" id="alamat" name="alamat" required>{{ $kontak->alamat ?? '' }}</textarea>
            </div>
            <div class="mb-3">
                <label for="telepon" class="form-label">Telepon</label>
                <input type="text" class="form-control" id="telepon" name="telepon"
                    value="{{ $kontak->telepon ?? '' }}" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ $kontak->email ?? '' }}"
                    required>
            </div>
            <div class="mb-3">
                <label for="pesan" class="form-label">Pesan</label>
                <textarea class="form-control" id="pesan" name="pesan">{{ $kontak->pesan ?? '' }}</textarea>
            </div>
        </div>
    </section>
@endsection
