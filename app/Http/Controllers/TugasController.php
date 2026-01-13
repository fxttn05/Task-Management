<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use App\Models\Matakuliah;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TugasController extends Controller
{
    // matakuliah
    public function matakuliah(){
        $matakuliah = Matakuliah::where("user_id", Auth::id())->orderBy('semester')->get()->groupBy('semester');;

        return view('user.tugas.matakuliah.index', compact('matakuliah'));
    }

    public function TambahMatakuliah(Request $request){

        Matakuliah::create([
            "user_id" => Auth::id(),
            "nama_mata_kuliah" => $request->nama_mata_kuliah,
            "nama_dosen" => $request->nama_dosen,
            "semester" => $request->semester,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->back();
    }

    public function UpdateMatakuliah(Request $request, $id){
        Matakuliah::where('id', $id)->where('user_id', Auth::id())->update([
            'nama_mata_kuliah' => $request->nama_mata_kuliah,
            'nama_dosen' => $request->nama_dosen,
            'semester' => $request->semester,
            'updated_at' => now()
        ]);

        return redirect()->back();
    }

    public function DeleteMatakuliah($id){
        $matakuliah = Matakuliah::where('id', $id)->where('user_id', Auth::id());
        $matakuliah->delete();

        $tugas = Tugas::where('mata_kuliah_id', $id);
        $tugas->delete();
        return redirect()->back();
    }

    // tugas
    public function tugas($id){
        $m_id = Matakuliah::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $tugas = Tugas::where("mata_kuliah_id", $id)->get();

        return view('user.tugas.tugas.index', [
            'm_id' => $m_id,
            'tugas' => $tugas
        ]);
    }

    public function TambahTugas(Request $request){

        Tugas::create([
            "mata_kuliah_id" => $request->id,
            "judul" => $request->judul,
            "status" => $request->status,
            "deadline" => $request->deadline,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->back();
    }

    public function UpdateTugas(Request $request, $id){
        $request->validate([
            'judul'    => 'required|string',
            'status'   => 'required',
            'deadline' => 'required|date',
            'file'     => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120'
        ]);

        // ambil data tugas lama
        $tugas = Tugas::where('id', $id)->firstOrFail();
        $data = [
            'judul'    => $request->judul,
            'status'   => $request->status,
            'deadline' => $request->deadline,
            'updated_at' => now()
        ];

        // jika upload file baru
        if ($request->hasFile('file')) {
            // hapus file lama
            if ($tugas->file && Storage::disk('public')->exists($tugas->file)) {
                Storage::disk('public')->delete($tugas->file);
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
        $tugas->update($data);
        return redirect()->back();
    }

    public function DeleteTugas($id){
        $tugas = Tugas::where("id", $id);
        $tugas->delete();
        return redirect()->back();
    }
}
