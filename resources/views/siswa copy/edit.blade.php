@extends('layouts.layouts')

@section('content')
    <section id="siswa" style="margin-top: 100px" class="py-5">
        <div class="container col-xxl-8">
            <div class="header-berita text-center">
                <h2 class="fw-bold">Halaman Edit Data</h2>
            </div>
            <div class="row table-responsive py-5">
                <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="">Nama Siswa</label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama"
                            value="{{ old('nama', $siswa->nama) }}">
                    </div>

                    <div class="form-group mb-3">
                        <select id="jenis_kelamin" name="jenis_kelamin" class="form-select"
                            aria-label="Default select example">
                            <option selected>Pilih Jenis Kelamin</option>
                            <option value="L" @if ($siswa->jenis_kelamin == 'L') selected @endif>Laki-laki</option>
                            <option value="P" @if ($siswa->jenis_kelamin == 'P') selected @endif>Perempuan</option>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="">Agama</label>
                        <input type="text" class="form-control @error('agama') is-invalid @enderror" name="agama"
                            value="{{ old('agama', $siswa->agama) }}">
                    </div>

                    <div class="form-group mb-3">
                        <label for="">Alamat</label>
                        <textarea class="form-control" name="alamat" placeholder="Masukan Alamat" id="floatingTextarea">{{ old('alamat', $siswa->alamat) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-warning">Update</button>
                </form>
            </div>
        </div>
    </section>
@endsection
