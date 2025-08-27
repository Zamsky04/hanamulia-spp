@extends('layouts.layouts')

@section('content')
    <section id="siswa" style="margin-top: 100px" class="py-5">
        <div class="container col-xxl-8">
            <div class="header-berita text-center">
                <h2 class="fw-bold">Data Siswa SDTQ Hana Mulia</h2>
            </div>

            <a href="" class="btn btn-primary py-3" data-bs-toggle="modal" data-bs-target="#tambahSiswa">Tambah Siswa</a>

            {{-- Pesan Sukses --}}
            @if (session()->has('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Informasi</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Menampilkan Error Validasi --}}
            @if (count($errors) > 0)
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            {{-- Menampilkan Error Validasi --}}

            <!-- Modal -->
            <div class="modal fade" id="tambahSiswa" tabindex="-1" aria-labelledby="tambahSiswaLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="tambahSiswaLabel">Modal Siswa</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ route('siswa.store') }}" method="POST">
                                @csrf

                                <div class="form-group mb-3">
                                    <label for="">Nama Siswa</label>
                                    <input type="text" name="nama" placeholder="Masukan Nama" class="form-control">
                                </div>

                                <div class="form-group mb-3">
                                    <select id="jenis_kelamin" name="jenis_kelamin" class="form-select"
                                        aria-label="Default select example">
                                        <option selected>Pilih Jenis Kelamin</option>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="">Agama</label>
                                    <input type="text" name="agama" placeholder="Masukan Agama" class="form-control">
                                </div>

                                <div class="form-group mb-3">
                                    <label for="">Alamat</label>
                                    <textarea class="form-control" name="alamat" placeholder="Masukan Alamat" id="floatingTextarea"></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal -->
            <div class="row table-responsive py-5">
                <table class="table table-hover table-bordered">
                    <tr>
                        <th>Nama Siswa</th>
                        <th>Jenis Kelamin</th>
                        <th>Agama</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                    @foreach ($siswas as $siswa)
                        <tr>
                            <td>{{ $siswa->nama }}</td>
                            <td>{{ $siswa->jenis_kelamin }}</td>
                            <td>{{ $siswa->agama }}</td>
                            <td>{{ $siswa->alamat }}</td>
                            <td>
                                <a href="{{ route('siswa.edit', $siswa->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <a href="{{ route('siswa.destroy', $siswa->id) }}" class="btn btn-danger btn-sm"
                                    method="POST" onclick="return confirm('Apakah anda yakin?')">Hapus</a>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </section>
@endsection
