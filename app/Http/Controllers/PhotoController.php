<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\Request;

class PhotoController extends Controller
{
    public function index()
    {
        return view('admin.photo.index', [
            'photos' => Photo::orderBy('id', 'desc')->get()
        ]);
    }
    public function store(Request $request)
    {
        $rules = [
            'judul' => 'required|string|max:255',
            'image' => 'required|file|image|max:1024|mimes:jpg,jpeg,png,webp',
        ];

        $messages = [
            'judul.required' => 'Judul wajib diisi!',
            'image.required' => 'Image wajib diisi!',
            'image.image' => 'File harus berupa gambar!',
            'image.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp!',
            'image.max' => 'Ukuran gambar maksimal 1MB!',
        ];

        $this->validate($request, $rules, $messages);

        // Proses Upload Image
        $fileName = time() . '.' . $request->file('image')->extension();
        $request->file('image')->storeAs('public/photo', $fileName);

        // Simpan Data ke Database
        Photo::create([
            'judul' => $request->judul,
            'image' => $fileName,
        ]);

        return redirect()->route('photo.index')->with('success', 'Data Foto berhasil ditambahkan!');
    }

    public function update(Request $request, Photo $photo)
    {
        # Jika ada image baru
        if ($request->hasFile('image')) {
            $fileCheck = 'required|max:1000|mimes:jpg,jpeg,png';
        } else {
            $fileCheck = '';
        }

        $rules = [
            'judul' => 'required|string|max:255',
            'image' => 'required|file|image|max:1024|mimes:jpg,jpeg,png,webp',
        ];

        $messages = [
            'judul.required' => 'Judul wajib diisi!',
            'image.required' => 'Image wajib diisi!',
            'image.image' => 'File harus berupa gambar!',
            'image.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp!',
            'image.max' => 'Ukuran gambar maksimal 1MB!',
        ];

        $this->validate($request, $rules, $messages);

        // Cek jika ada image baru
        if ($request->hasFile('image')) {
            if (\File::exists('storage/photo/' . $photo->image)) {
                \File::delete('storage/photo/' . $request->old_image);
            }
            $fileName = time() . '.' . $request->image->extension();
            $request->file('image')->storeAs('public/photo', $fileName);
        }

        if ($request->hasFile('image')) {
            $checkFileName = $fileName;
        } else {
            $checkFileName = $request->old_image;
        }

        $photo->update([
            'judul' => $request->judul,
            'image' => $checkFileName,
        ]);

        return redirect(route('photo.index'))->with('success', 'Data Foto berhasil diupdate!');
    }
    public function destroy(Photo $photo)
    {
        if ($photo->image && \File::exists(public_path('storage/photo/' . $photo->image))) {
            \File::delete(public_path('storage/photo/' . $photo->image));
        }

        $photo->delete();

        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}
