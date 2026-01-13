@extends('layout')
@section('title', 'Statistik')
@section('content')
<!--Content Header-->
<div class="app-content-header">
    <div class="container-fluid">
        <div class="">
            <h2 class="mb-0">Statistik Sistem</h2>
            <p class="mb-0 text-muted">Informasi umum sistem tanpa mengakses konten pribadi pengguna</p>
        </div>
    </div>
</div>
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-sm-6 col-md-4">
                <div class="info-box text-white" style="background-color:#575BA6">
                    <span class="info-box-icon">
                        <span class="info-box-number">{{$jumlahUser}}</span>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Pengguna Terdaftar</span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <div class="info-box text-white" style="background-color:#E7C58A">
                    <span class="info-box-icon">
                        <span class="info-box-number">{{$jumlahFile}}</span>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total File Tersimpan</span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <div class="info-box text-white" style="background-color:#E7C58A">
                    <span class="info-box-icon">
                        <span class="info-box-number">{{$jumlahAktivitasToday}}</span>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Aktivitas Hari ini</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 border rounded-3 p-4">
            <h5>Daftar Pengguna Terdaftar</h5>
                @foreach($aktivitas as $a)
                <div class="d-flex align-items-center px-4 py-3 border rounded-3 mb-2">
                    <div class="me-2" style="width: 5%">
                        @if($a->is_admin == 'ya')
                            <i class="bi bi-tools rounded-circle px-2 py-1" style="font-size: 1.5rem; background-color: rgba(212, 179, 121, 0.2); color:#D4B379"></i>
                        @else
                            <i class="bi bi-person-circle rounded-circle px-2 py-1" style="font-size: 1.5rem; background-color: rgba(115, 156, 74, 0.2); color:#739C4A"></i>
                        @endif
                    </div>
                    <div class="me-3" style="width: 80%">
                        <h6 class="mb-0">{{$a->name}}</h6>
                        <p class="mb-0"><small><td>{{ $a->email }}</td></small></p>
                    </div>
                    <div style="width: 15%">
                        <p class="mb-0 text-end">Bergabung</p>
                        <p class="mb-0 text-end">{{ $a['created_at']->format('d F Y') }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection