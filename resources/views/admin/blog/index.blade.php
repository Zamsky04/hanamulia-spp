@extends('layouts.dashboard.master')

@section('content')
    <section id="blog">
        <div class="main">
            <div class="container-xxl flex-grow-1 container-p-y">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold ">Halaman Blog Artikel</h6>
                        <a href="{{ route('blog.create') }}" class="btn btn-primary float-right mt-3">Buat Artikel</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover dataTable" id="dataTable" width="100%"
                                cellspacing="0" role="grid" aria-describedby="dataTable_info" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Image</th>
                                        <th>Judul</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $no = 1;
                                    @endphp
                                    @foreach ($artikels as $artikel)
                                        <tr>
                                            <td>{{ $no++ }}</td>
                                            <td>
                                                <img src="{{ asset('storage/artikel/' . $artikel->image) }}"height="100">
                                            </td>
                                            <td>
                                                {{ $artikel->judul }}
                                            </td>
                                            <td>
                                                <a href="{{ route('blog.edit', $artikel->id) }}" class="btn"><i
                                                        class="fas fa-edit"></i></a>
                                                <a href="javascript:void(0);" class="btn delete"
                                                    artikel-id="{{ $artikel->id }}">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('footer')
    <script>
        $(document).on('click', '.delete', function(e) {
            e.preventDefault();

            var artikel_id = $(this).attr('artikel-id');

            swal({
                title: "Kamu Yakin?",
                text: "Mau dihapus artikel ini?",
                icon: "warning",
                buttons: ["Batal", "Hapus"],
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    $.ajax({
                        url: "/blog/" + artikel_id, // RESTful URL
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
