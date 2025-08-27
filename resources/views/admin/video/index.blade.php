@extends('layouts.dashboard.master')

@section('content')
    <section>
        <div class="main">
            <div class="container-xxl flex-grow-1 container-p-y">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold ">VIDEO KEGIATAN</h6>
                        <button href="" class="btn btn-primary float-right mt-3" data-bs-toggle="modal"
                            data-bs-target="#tambahVideo">Tambah
                            Video</button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive py-3">
                            <table class="table table-bordered table-hover dataTable" id="dataTable" width="100%"
                                cellspacing="0" role="grid" aria-describedby="dataTable_info" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul</th>
                                        <th>Video</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
$no = 1;
                                    @endphp
                                    @foreach ($videos as $video)
                                        <tr>
                                            <td>{{ $no++ }}</td>
                                            <td>
                                                {{ $video->judul }}
                                            </td>
                                            <td>
                                                <iframe height="150"
                                                    src="https://www.youtube.com/embed/{{ $video->youtube_code }}"
                                                    title="YouTube video player" frameborder="0"
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                    referrerpolicy="strict-origin-when-cross-origin"
                                                    allowfullscreen></iframe>
                                            </td>
                                            <td>
                                                <a href="#" class="btn"
                                                    data-bs-target="#editVideo{{ $video->id }}" data-bs-toggle="modal"><i
                                                        class="fas fa-edit"></i></a>
                                                <a href="javascript:void(0);" class="btn delete"
                                                    video-id="{{ $video->id }}">
                                                    <i class="fas fa-trash"></i>
                                                </a>

                                            </td>
                                        </tr>

                                        <!-- Modal Edit -->
                                        <div class="modal fade" id="editVideo{{ $video->id }}" tabindex="-1"
                                            aria-labelledby="editVideoLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h1 class="modal-title fs-5" id="editVideoLabel">Modal
                                                            Edit</h1>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form action="{{ route('video.update', $video->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('PUT')

                                                            <input type="hidden" name="id_video"
                                                                value="{{ $video->id }}">

                                                            <div class="form-group mb-3">
                                                                <label for="">Judul</label>
                                                                <input type="text" name="judul" class="form-control"
                                                                    value="{{ $video->judul }}">
                                                            </div>

                                                            <div class="form-group mb-3">
                                                                <label for="">Youtube Code</label>
                                                                <input type="text" name="youtube_code"
                                                                    class="form-control" value="{{ $video->youtube_code }}">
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
    <div class="modal fade" id="tambahVideo" tabindex="-1" aria-labelledby="tambahVideoLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header text_black">
                    <h1 class="modal-title fs-5" id="tambahVideoLabel">Modal Video</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('video.store') }}" method="POST">
                        @csrf

                        <div class="form-group mb-3">
                            <label for="judul" class="text-black">Judul Video</label>
                            <input type="text" id="judul" name="judul" placeholder="Masukan Judul Video"
                                class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul') }}">

                            @error('judul')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="youtube_code" class="text-black">Youtube Code</label>
                            <input type="text" id="youtube_code" name="youtube_code"
                                placeholder="Masukan Code Youtube dari url setelah tanda (=)"
                                class="form-control @error('youtube_code') is-invalid @enderror"
                                value="{{ old('youtube_code') }}">

                            @error('youtube_code')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                    <!-- Pesan Error Umum -->
                    @if ($errors->any())
                        <script>
                            document.addEventListener("DOMContentLoaded", function () {
                                var myModal = new bootstrap.Modal(document.getElementById('tambahVideo'));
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
            e.preventDefault();

            var video_id = $(this).attr('video-id');

            swal({
                title: "Kamu Yakin?",
                text: "Mau dihapus data video dengan id " + video_id + "?",
                icon: "warning",
                buttons: ["Batal", "Hapus"],
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    $.ajax({
                        url: "/video/" + video_id, // RESTful URL
                        type: "DELETE",
                        data: {
                            _token: "{{ csrf_token() }}" // CSRF Token
                        },
                        success: function(response) {
                            swal("Berhasil!", response.message, "success")
                                .then(() => location.reload());
                        },
                        error: function(xhr) {
                            let errorMessage = xhr.responseJSON?.message ||
                                "Data gagal dihapus.";
                            swal("Gagal!", errorMessage, "error");
                        }
                    });
                }
            });
        });
    </script>
@endsection
