<?php

namespace App\Http\Controllers;

use App\Models\Catatan;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CatatanController extends Controller
{
    public function Catatan(){
        $catatan = Catatan::where("user_id", Auth::id())->get();

        return view('user.catatan.index', compact('catatan'));
    }

    public function TambahCatatan(Request $request){
        // VALIDASI
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'isi_catatan' => 'required|string',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ]);
        $namaFile = null;

        // CEK JIKA ADA FILE
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            // ambil nama asli tanpa ekstensi
            $namaAsli = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            // ganti spasi jadi _
            $namaAsli = str_replace(' ', '_', $namaAsli);
            $namaAsli = Str::slug($namaAsli, '_');
            // ekstensi file
            $ext = $file->getClientOriginalExtension();
            // nama akhir
            $namaFile = time() . '_' . $namaAsli . '.' . $ext;
            // simpan ke storage
            $data['file'] = $file->storeAs('tugas', $namaFile, 'public');
        }

        Catatan::create([
            'user_id' => Auth::id(),
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'isi_catatan' => $request->isi_catatan,
            'file' => $namaFile,
            'created_at' => now()
        ]);

        return redirect()->back();
    }

    public function UpdateCatatan(Request $request, $id){
        // VALIDASI
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'isi_catatan' => 'required|string',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ]);

        // ambil data tugas lama
        $catatan = Catatan::where('id', $id)->firstOrFail();
        $data = [
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'isi_catatan' => $request->isi_catatan,
            'updated_at' => now()
        ];

        // jika upload file baru
        if ($request->hasFile('file')) {
            // hapus file lama
            if ($catatan->file && Storage::disk('public')->exists($catatan->file)) {
                Storage::disk('public')->delete($catatan->file);
            }
            $file = $request->file('file');
            // nama asli tanpa ekstensi
            $namaAsli = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            // ganti spasi jadi _
            $namaAsli = str_replace(' ', '_', $namaAsli);
            $namaAsli = Str::slug($namaAsli, '_');
            // ekstensi file
            $ext = $file->getClientOriginalExtension();
            // nama file final
            $filename = time() . '_' . $namaAsli . '.' . $ext;
            // simpan file
            $data['file'] = $file->storeAs('tugas', $filename, 'public');
        }

        // update data
        $catatan->update($data);
        return redirect()->back();
    }

    public function DeleteCatatan($id){
        $catatan = Catatan::where("id", $id);
        $catatan->delete();
        return redirect()->back();
    }
}
