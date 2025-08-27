<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" href="{{ asset('assets/logo/logo-hanamulia.ico') }}">
    <title>SDTQ Hana Mulia</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    {{-- AOS --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    {{-- Magnific --}}
    <link rel="stylesheet" href="{{ asset('assets/css/magnific.css') }}">
    {{-- Summernote CSS di antara Head --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs5.min.css" />

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body>

    {{-- Navbar --}}
    @include('layouts.navbar')
    {{-- Navbar --}}

    {{-- Content --}}
    @yield('content')

    {{-- Footer --}}
    <section id="footer" class="bg-white" data-aos="zoom-out">
        <div class="container py-5">
            <footer>
                <div class="row">
                    {{-- Kolom 1 Navigasi --}}
                    <div class="col-12 col-md-3 mb-3">
                        <h5 class="fw-bold mb-3">Navigasi</h5>
                        <div class="d-flex">
                            <ul class="nav flex-column me-4">
                                <li class="nav-item mb-2"><a href="/profil-sekolah"
                                        class="nav-link p-0 text-muted link-hover">Profil</a></li>
                                <li class="nav-item mb-2"><a href="/berita"
                                        class="nav-link p-0 text-muted link-hover">Berita</a></li>
                                <li class="nav-item mb-2"><a href="/foto"
                                        class="nav-link p-0 text-muted link-hover">Gallery</a></li>
                                <li class="nav-item mb-2"><a href="/kontak"
                                        class="nav-link p-0 text-muted link-hover">Kontak</a></li>
                            </ul>
                        </div>
                    </div>

                    {{-- Kolom 1 Navigasi --}}

                    {{-- Kolom 2 Social Media --}}
                    <div class="col-12 col-md-3 mb-3">
                        <h5 class="fw-bold mb-3">Follow Kami</h5>
                        <div class="d-flex mb-3 social-icons">
                            <a href="https://www.instagram.com/sdtqhanamulia?igsh=MTQyb2dlNzN2amFoYQ==" target="_blank"
                                class="text-decoration-none text-dark">
                                <img src="{{ asset('assets/image/il-ig.svg') }}" height="30" width="30"
                                    class="me-4" alt="">
                            </a>
                            {{-- <a href="" target="_blank" class="text-decoration-none text-dark">
                                <img src="{{ asset('assets/image/il-fb.svg') }}" height="30" width="30"
                                    class="me-4" alt="">
                            </a> --}}
                            {{-- <a href="" target="_blank" class="text-decoration-none text-dark">
                                <img src="{{ asset('assets/image/il-tiktok.svg') }}" height="30" width="30"
                                    class="me-4" alt="">
                            </a> --}}
                            <a href="https://www.youtube.com/@sdtqhanamulia6161/featured" target="_blank"
                                class="text-decoration-none text-dark">
                                <img src="{{ asset('assets/image/il-yt.svg') }}" height="30" width="30"
                                    class="me-4" alt="">
                            </a>
                        </div>
                    </div>
                    {{-- Kolom 2 Social Media --}}

                    {{-- Kolom 3 Kontak --}}
                    <div class="col-12 col-md-3 mb-3">
                        <h5 class="font-inter fw-bold mb-3">Kontak Kami</h5>
                        <ul class="nav flex-column">
                            <li class="nav-item mb-2"><a href="#"
                                    class="nav-link p-0 text-muted">infosekolah.sch.id</a></li>
                        </ul>
                        <ul class="nav flex-column">
                            <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-muted">098765432123</a>
                            </li>
                        </ul>
                        <ul class="nav flex-column">
                            <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-muted">kakakakak</a>
                            </li>
                        </ul>
                        <ul class="nav flex-column">
                            <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-muted">yayaya</a>
                            </li>
                        </ul>
                    </div>
                    {{-- Kolom 3 Kontak --}}

                    {{-- Kolom 4 Alamat --}}
                    <div class="col-12 col-md-3 mb-3">
                        <h5 class="font-inter fw-bold mb-3">Alamat</h5>
                        <p>Jl. Raya Mekarsari, Mekarsari, Kec. Rajeg, Kabupaten Tangerang, Banten 15540</p>
                    </div>
                    {{-- Kolom 4 Alamat --}}
                </div>
            </footer>
        </div>
    </section>
    {{-- Footer --}}

    <section class="bg-light border-top">
        <div class="container py-4">
            <div class="d-flex justify-content-between">
                <div>
                    SDTQ Hana Mulia
                </div>
                <div class="d-flex">
                    <p class="me-4">Syarat & Ketentuan</p>
                    <p>
                        <a href="/kebijakan" class="text-decoration-none text-dark">Kebijakan Privacy</a>
                    </p>
                </div>
            </div>
        </div>
    </section>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    {{-- jQuery 1.7.2+ or Zepto.js 1.0+ --}}
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
    <script src="{{ asset('assets/js/magnific.js') }}"></script>

    {{-- JQUERY --}}
    {{-- <script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" --}}
    {{-- crossorigin="anonymous"></script> --}}
    {{-- Summernote JS --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#summernote').summernote({
                height: 200,
            });
        });
        const navbar = document.querySelector(".fixed-top");
        window.onscroll = () => {
            if (window.scrollY > 100) {
                navbar.classList.add("scroll-nav-active");
                navbar.classList.add("text-nav-active");
                // navbar.classList.remove("navbar-dark");
            } else {
                navbar.classList.remove("scroll-nav-active");
                // navbar.classList.add("navbar-dark");
            }
        };
        // Animasi AOS
        AOS.init();

        // Magnific
        $(document).ready(function() {
            $('.image-link').magnificPopup({
                type: 'image',
                retina: {
                    ratio: 1,
                    replaceSrc: function(item, ratio) {
                        return item.src.replace(/\.\w+$/, function(n) {
                            return '@2x' + m;
                        });
                    }
                }
            });
        })
    </script>
</body>

</html>
{{-- Content --}}
