<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Kontak;
use App\Models\Photo;
use App\Models\Profile;
use App\Models\Siswa;
use App\Models\Video;
use Illuminate\Http\Request;

class AppController extends Controller
{
    public function index()
    {
        return view('welcome', [
            'artikels' => Blog::orderBy('id', 'desc')->limit(3)->get(),
            'videos' => Video::orderBy('id', 'desc')->limit(3)->get(),
            'photos' => Photo::orderBy('id', 'desc')->limit(4)->get(),
            'profiles' => Profile::orderBy('id', 'desc')->limit(4)->get(),
            'kontaks' => Kontak::orderBy('id', 'desc')->limit(4)->get()
        ]);
    }

    public function berita()
    {
        return view('berita.berita', [
            'artikels' => Blog::orderBy('id', 'desc')->get()
        ]);
    }
    public function detail($slug)
    {
        $artikel = Blog::where('slug', $slug)->first();
        return view('berita.detail', [
            'artikel' => $artikel
        ]);
    }
    public function foto()
    {
        return view('photo.foto', [
            'photos' => Photo::orderBy('id', 'desc')->get()
        ]);
    }

    public function profil()
    {
        return view('profile_sekolah.profil-sekolah', [
            'profiles' => Profile::orderBy('id', 'desc')->get()
        ]);
    }
    public function kontak()
    {
        $kontak = Kontak::first(); // Ambil data pertama, karena hanya satu data kontak
        return view('kontak_kami.kontak', compact('kontak'));
    }

    public function siswa()
    {
        return view('siswa.index', [
            'siswas' => Siswa::all()
        ]);
    }
}
