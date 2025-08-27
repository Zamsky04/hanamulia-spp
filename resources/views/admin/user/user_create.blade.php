@extends('layouts.dashboard.master')

@section('content')
    <section id="user">
        <div class="main">
            <div class="container-xxl flex-grow-1 container-p-y">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h5 class="card-header">{{ $title }}</h5>
                    </div>
                    <div class="card-body">
                        {!! Form::model($model, ['route' => $route, 'method' => $method]) !!}
                        @if ($method == 'PUT')
                            @method('PUT')
                        @endif
                        <div class="form-group">
                            <label for="name">Nama</label>
                            {!! Form::text('name', null, ['class' => 'form-control', 'autofocus']) !!}
                            <span class="text-danger">{{ $errors->first('name') }}</span>
                        </div>
                        <div class="form-group mt-3">
                            <label for="nohp">No HP</label>
                            {!! Form::text('nohp', null, ['class' => 'form-control']) !!}
                            <span class="text-danger">{{ $errors->first('nohp') }}</span>
                        </div>
                        <div class="form-group mt-3">
                            <label for="email">Email</label>
                            {!! Form::text('email', null, ['class' => 'form-control']) !!}
                            <span class="text-danger">{{ $errors->first('email') }}</span>
                        </div>
                        @if (\Route::is('user.create'))
                            <div class="form-group mt-3">
                                <label for="role">Role</label>
                                {!! Form::select(
                                    'role',
                                    [
                                        'admin' => 'Admin',
                                    ],
                                    null,
                                    ['class' => 'form-control'],
                                ) !!}
                                <span class="text-danger">{{ $errors->first('role') }}</span>
                            </div>
                        @endif
                        <div class="form-password-toggle mt-3">
                            <label class="form-label" for="basic-default-password32">Password</label>
                            <div class="input-group input-group-merge">
                                <input name="password" type="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    id="basic-default-password32" placeholder="············"
                                    aria-describedby="basic-default-password" fdprocessedid="grojgn"
                                    data-has-listeners="true">
                                <span class="input-group-text cursor-pointer" id="basic-default-password"><i
                                        class="bx bx-hide"></i></span>
                            </div>

                            <!-- Menampilkan pesan error untuk password -->
                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {!! Form::submit($button, ['class' => 'btn btn-primary mt-3']) !!}
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
