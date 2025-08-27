@extends('auth.login_auth')

@section('content')
    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner py-4">
                <div class="card">
                    <div class="card-body">
                        <h4 class="mb-2">Lupa Password? 🔒</h4>
                        <p class="mb-4">Masukkan email Anda dan kami akan mengirimkan instruksi untuk mereset password Anda
                        </p>

                        <!-- Alert Info untuk bantuan WhatsApp -->
                        <div class="alert alert-info">
                            Jika ayah bunda kesulitan dalam mengubah password, silahkan hubungi Nomor Whatsapp berikut:
                            <a href="https://wa.me/+6285311065944" target="blank" class="link-primary">
                                <span> Link Whatsapp</span></a>
                        </div>

                        <!-- Menampilkan alert jika link reset password berhasil dikirim -->
                        @if (session('status'))
                            <div class="alert alert-success">
                                {{ session('status') }}
                            </div>
                        @endif

                        <!-- Form untuk pengiriman email reset password -->
                        <form action="{{ route('password.email') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder="Masukkan email Anda" required autofocus>
                            </div>
                            <button type="submit" class="btn btn-primary d-grid w-100 mb-3">Kirim Link Reset</button>
                        </form>

                        <!-- Link untuk kembali ke login -->
                        <div class="text-center mt-3">
                            <a href="{{ route('login') }}" class="d-flex align-items-center justify-content-center">
                                <i class="bx bx-chevron-left scaleX-n1-rtl bx-sm"></i>
                                Kembali ke Login
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
