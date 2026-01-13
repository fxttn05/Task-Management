<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Tugas;
use App\Models\Catatan;
use App\Models\Matakuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function Home(){
        $userId = Auth::id();

        $totalTugas = Tugas::whereHas('matakuliah', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->count();
        $tugasSelesai = Tugas::where('status', 'selesai')->whereHas('matakuliah', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->count();
        $tugasBelum = Tugas::where('status', 'belum selesai')->whereHas('matakuliah', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->count();
        $catatan = Catatan::where('user_id', $userId)->count();
        
        return view('user.dashboard', compact('totalTugas', 'tugasSelesai', 'tugasBelum', 'catatan'));
    }

    public function profile(){
        $profile = User::where('id', Auth::id())->first();
        
        return view('user.profil.profil', compact('profile'));
    }

    public function EditProfil(){
        $profile = User::where('id', Auth::id())->first();
        
        return view('user.profil.edit', compact('profile'));
    }

    public function ProfileEdit(Request $request){
        User::where('id', Auth::id())->update([
            'name' => $request->name,
            'email' => $request->email,
            'npm' => $request->npm,
            'semester' => $request->semester,
            'program_studi' => $request->program_studi,
            'updated_at' => now()
        ]);
        
        return redirect('profil');
    }

    public function UpdatePassword(Request $request){
        User::where('id', Auth::id())->update([
            'password'=> $request->password
        ]);
        return redirect()->back();
    }

    // admin
    public function HomeAdmin(){
        // tugas
        $tugas = Tugas::with('matakuliah.user')->select('id','judul','updated_at','mata_kuliah_id')->get()->map(function ($item) {
                return [
                    'id'         => $item->id,
                    'nama'       => $item->judul,
                    'tipe'       => 'tugas',
                    'updated_at' => $item->updated_at,
                    'user'       => $item->matakuliah->user->name ?? '-',
                ];
            });

        // catatan
        $catatan = Catatan::with('user')->select('id','judul','updated_at','user_id')->get()->map(function ($item) {
                return [
                    'id'         => $item->id,
                    'nama'       => $item->judul,
                    'tipe'       => 'catatan',
                    'updated_at' => $item->updated_at,
                    'user'       => $item->user->name ?? '-',
                ];
            });

        // gabung
        $aktivitas = collect($tugas)->merge($catatan)->sortByDesc('updated_at')->take(10);
        $jumlahUser = User::count();
        $jumlahCatatan = Catatan::count();
        $jumlahTugas = Tugas::count();
        $jumlahTugasBelum = Tugas::where('status', 'belum selesai')->count();
        $jumlahTugasSelesai = Tugas::where('status', 'selesai')->count();

        return view('admin.dashboard', compact('aktivitas', 'jumlahUser', 'jumlahCatatan', 'jumlahTugas', 'jumlahTugasBelum', 'jumlahTugasSelesai'));
    }

    public function StatistikAdmin(){
        $tugasToday = Tugas::whereDate('created_at', Carbon::today())->count();
        $catatanToday = Catatan::whereDate('created_at', Carbon::today())->count();
        $userToday = User::whereDate('created_at', Carbon::today())->count();
        $jumlahAktivitasToday = $tugasToday + $catatanToday + $userToday;

        $aktivitas = User::orderBy('created_at', 'desc')->get();

        $jumlahUser = User::count();

        $fileCatatan = Catatan::whereNotNull('file')->count();
        $fileTugas = Tugas::whereNotNull('file')->count();
        $jumlahFile = $fileCatatan + $fileTugas;
        return view('admin.statistik', compact('aktivitas', 'jumlahAktivitasToday', 'jumlahUser', 'jumlahFile'));

    }

    public function KelolaUserAdmin(){
        $user = User::get();
        return view('admin.user.index', compact('user'));
    }
    public function TambahUserAdmin(Request $request){
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'is_admin' => $request->is_admin,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back();
    }
    public function UpdateUserAdmin(Request $request, $id){
        User::where("id", $id)->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'is_admin' => $request->is_admin,
            'updated_at' => now()
        ]);

        return redirect()->back();
    }
    public function DeleteUserAdmin($id){
        $user = User::where("id", $id);
        $user->delete();
        return redirect()->back();
    }
}
