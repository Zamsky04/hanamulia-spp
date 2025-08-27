@extends('layouts.dashboard.master')

@section('content')
    <section id="photo">
        <div class="main">
            <div class="container-xxl flex-grow-1 container-p-y">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold ">Foto Kegiatan</h6>
                        <button href="" class="btn btn-primary float-right" data-bs-toggle="modal"
                            data-bs-target="#tambahPhoto">Upload
                            Foto</button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover dataTable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Image</th>
                                        <th>Kegiatan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
$no = 1;
                                    @endphp
                                    @foreach ($photos as $photo)
                                        <tr>
                                            <td>{{ $no++ }}</td>
                                            <td>
                                                <img src="{{ asset('storage/photo/' . $photo->image) }}"height="150">
                                            </td>
                                            <td>
                                                {{ $photo->judul }}
                                            </td>
                                            <td>
                                                <a href="#" class="btn"
                                                    data-bs-target="#editModal{{ $photo->id }}" data-bs-toggle="modal"><i
                                                        class="fas fa-edit"></i></a>
                                                <a href="javascript:void(0);" class="btn delete"
                                                    photo-id="{{ $photo->id }}">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>

                                        <!-- Modal Edit -->
                                        <div class="modal fade" id="editModal{{ $photo->id }}" tabindex="-1"
                                            aria-labelledby="editModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h1 class="modal-title fs-5" id="editModalLabel">Modal
                                                            Edit</h1>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form action="{{ route('photo.update', $photo->id) }}"
                                                            method="POST" enctype="multipart/form-data">
                                                            @csrf
                                                            @method('PUT')

                                                            <input type="hidden" name="id_photo"
                                                                value="{{ $photo->id }}">

                                                            <div class="form-group mb-3">
                                                                <label for="">Pilih Foto</label>
                                                                <div class="col-lg-4">
                                                                    <img src="{{ asset('storage/photo/' . $photo->image) }}"
                                                                        height="150" alt="">
                                                                </div>
                                                                <input type="hidden" name="old_image"
                                                                    value="{{ $photo->image }}">
                                                                <input type="file" name="image" class="form-control">
                                                            </div>

                                                            <div class="form-group mb-3">
                                                                <label for="">Nama Kegiatan</label>
                                                                <input type="text" name="judul" class="form-control"
                                                                    value="{{ $photo->judul }}">
                                                            </div>
                                                            <button type="submit" class="btn btn-primary">Update</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Modal Edit -->
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal -->
    <div class="modal fade" id="tambahPhoto" tabindex="-1" aria-labelledby="tambahPhotoLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header text-black">
                    <h1 class="modal-title fs-5" id="tambahPhotoLabel">Tambah Foto</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="photoForm" action="{{ route('photo.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Judul Kegiatan -->
                        <div class="form-group mb-3">
                            <label for="judul" class="text-black">Nama Kegiatan</label>
                            <input type="text" id="judul" name="judul" placeholder="Masukkan Judul Kegiatan"
                                class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul') }}">

                            @error('judul')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Foto Kegiatan -->
                        <div class="form-group mb-3">
                            <label for="image" class="text-black">Pilih Foto</label>
                            <input type="file" id="image" name="image"
                                class="form-control @error('image') is-invalid @enderror">

                            @error('image')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>

                    <!-- Menampilkan Modal Jika Ada Error -->
                    @if ($errors->any())
                        <script>
                            document.addEventListener("DOMContentLoaded", function () {
                                var myModal = new bootstrap.Modal(document.getElementById('tambahPhoto'));
                                myModal.show();
                            });
                        </script>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
@endsection

@section('footer')
    <script>
        $(document).on('click', '.delete', function(e) {
            e.preventDefault(); // Mencegah perilaku default link

            var photo_id = $(this).attr('photo-id');

            swal({
                title: "Kamu Yakin?",
                text: "Mau dihapus foto dengan ID " + photo_id + "?",
                icon: "warning",
                buttons: ["Batal", "Hapus"],
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    $.ajax({
                        url: "/photo/" + photo_id, // Rute RESTful
                        type: "DELETE", // Metode HTTP DELETE
                        data: {
                            _token: "{{ csrf_token() }}" // Tambahkan CSRF token
                        },
                        success: function(response) {
                            swal("Berhasil!", response.message, "success")
                                .then(() => location.reload());
                        },
                        error: function(xhr) {
                            swal("Gagal!", "Data gagal dihapus.", "error");
                        }
                    });
                }
            });
        });
    </script>
@endsection
