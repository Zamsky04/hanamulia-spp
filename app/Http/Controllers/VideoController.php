<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;

class  VideoController extends Controller
{
    public function index()
    {
        return view('admin.video.index', [
            'videos' => Video::orderBy('id', 'desc')->get()
        ]);
    }
    public function store(Request $request)
    {
        \Log::info('Request Data:', $request->all());

        $rules = [
            'judul' => 'required|string|max:255',
            'youtube_code' => ['required', 'string', 'regex:/^[\w-]{11}$/'],
        ];

        $messages = [
            'judul.required' => 'Judul wajib diisi!',
            'judul.string' => 'Judul harus berupa teks!',
            'judul.max' => 'Judul tidak boleh lebih dari 255 karakter!',

            'youtube_code.required' => 'Kode Youtube wajib diisi!',
            'youtube_code.string' => 'Kode Youtube harus berupa teks!',
            'youtube_code.regex' => 'Kode Youtube tidak valid! Pastikan hanya menginputkan kode setelah tanda "=" dalam URL YouTube.',
        ];

        $this->validate($request, $rules, $messages);

        Video::create([
            'judul' => $request->judul,
            'youtube_code' => $request->youtube_code,
        ]);

        return redirect(route('video.index'))->with('success', 'Data Video berhasil ditambahkan!');
    }
    public function update(Request $request, Video $video)
    {
        $rules = [
            'judul' => 'required|string|max:255',
            'youtube_code' => ['required', 'string', 'regex:/^[\w-]{11}$/'],
        ];

        $messages = [
            'judul.required' => 'Judul wajib diisi!',
            'judul.string' => 'Judul harus berupa teks!',
            'judul.max' => 'Judul tidak boleh lebih dari 255 karakter!',

            'youtube_code.required' => 'Kode Youtube wajib diisi!',
            'youtube_code.string' => 'Kode Youtube harus berupa teks!',
            'youtube_code.regex' => 'Kode Youtube tidak valid! Pastikan hanya menginputkan kode setelah tanda "=" dalam URL YouTube.',
        ];

        $this->validate($request, $rules, $messages);


        $video->update([
            'judul' => $request->judul,
            'youtube_code' => $request->youtube_code,
        ]);

        return redirect(route('video.index'))->with('success', 'Data Video berhasil diupdate!');
    }
    public function destroy(Video $video)
    {
        if (!$video) {
            return response()->json(['message' => 'Data tidak ditemukan!'], 404);
        }

        $video->delete();

        return response()->json(['message' => 'Data berhasil dihapus!'], 200);
    }
}
