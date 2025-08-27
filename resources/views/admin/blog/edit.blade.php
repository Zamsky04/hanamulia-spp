@extends('layouts.dashboard.master')

@section('content')
    <section id="blog">
        <div class="main">
            <div class="container-xxl flex-grow-1 container-p-y">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold ">Edit Artikel</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <form action="{{ route('blog.update', $artikel->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="form-group mb-4">
                                    <label for="">Masukan Judul Kegiatan</label>
                                    <input type="text" class="form-control @error('judul') is-invalid @enderror"
                                        name="judul" value="{{ old('judul', $artikel->judul) }}">

                                    @error('judul')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group mb-4">
                                    <label for="">Pilih Foto Kegiatan</label>
                                    <input type="hidden" name="old_image" value="{{ $artikel->image }}">
                                    <div>
                                        <img src="{{ asset('storage/artikel/' . $artikel->image) }}" class="col-lg-4 mb-4"
                                            alt="">
                                    </div>
                                    <input type="file" class="form-control @error('image') is-invalid @enderror"
                                        name="image">
                                    @error('image')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group mb-4">
                                    <label for="">Artikel Berita</label>
                                    <textarea name="desc" id="summernote">
                                                    {!! $artikel->desc !!}
                                                </textarea>

                                    @error('desc')
                                        <div class="text-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary">Update</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
