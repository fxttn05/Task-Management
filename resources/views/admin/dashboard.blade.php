@extends('layout')
@section('title', 'Dashboard')
@section('content')
<!--Content Header-->
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="d-flex">
                    <img src="{{asset('Logo_big.png')}}" alt="" class="img-size-64 ">
                    <div class="">
                        <h2 class="mb-0 ms-3">C Task</h2>
                        <p class="mb-0 ms-3 text-muted">Halo Admin! Selamat datang kembali! Berikut ringkasan sistem.</p>
                    </div>
                </div>
            </div>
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
                        <span class="info-box-text">Jumlah Pengguna</span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <div class="info-box text-white" style="background-color:#3A2A2A">
                    <span class="info-box-icon">
                        <span class="info-box-number">{{$jumlahCatatan}}</span>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Catatan</span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <div class="info-box text-white" style="background-color:#E7C58A">
                    <span class="info-box-icon">
                        <span class="info-box-number">{{$jumlahTugas}}</span>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Tugas</span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <div class="info-box text-white" style="background-color:#86B05D">
                    <span class="info-box-icon">
                        <span class="info-box-number">{{$jumlahTugasSelesai}}</span>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">TotalTugas yang Sudah Selesai</span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <div class="info-box text-white" style="background-color:#C77974">
                    <span class="info-box-icon">
                        <span class="info-box-number">{{$jumlahTugasBelum}}</span>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total tugas yang Belum Selesai</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-2">
            <h5 class="mb-2">Menu Statistik</h5>
            <div class="row mt-2">
                <div class="col-12 col-md-6">
                    <div class="text-center">
                        <i class="bi bi-person-gear rounded-circle px-3" style="font-size: 4rem; background-color: rgba(87, 91, 166, 0.2); color:#575BA6"></i>
                        <h6 class="mt-3">Kelola Pengguna</h6>
                        <p><small class="text-muted">Manajemen data pengguna dan mahasiswa</small></p>
                        <a href="{{route('kelolaUserAdmin')}}">
                            <button style="width: 90%" class="btn btn-outline-secondary">Kelola &nbsp; <i class="bi bi-arrow-right"></i></button>
                        </a>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="text-center">
                        <i class="bi bi-file-earmark-text rounded-circle px-3" style="font-size: 4rem; background-color: rgba(115, 156, 74, 0.2); color:#739C4A"></i>
                        <h6 class="mt-3">Statistik Sistem</h6>
                        <p><small class="text-muted">Lihat statistik dan manajemen sistem</small></p>
                        <a href="{{route('statistikAdmin')}}">
                            <button style="width: 90%" class="btn btn-outline-secondary">Lihat &nbsp; <i class="bi bi-arrow-right"></i></button>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 border rounded-3 p-4">
            <h5>Aktivitas Terbaru Sistem</h5>
                @foreach($aktivitas as $a)
                <div class="d-flex align-items-center px-4 py-3 border rounded-3 mb-2">
                    <div class="me-2" style="width: 5%">
                        @if(ucfirst($a['tipe']) == 'Catatan')
                            <i class="bi bi-journal-text rounded-circle px-2 py-1" style="font-size: 1.5rem; background-color: rgba(115, 156, 74, 0.2); color:#739C4A"></i>
                        @else
                            <i class="bi bi-file-earmark-text rounded-circle px-2 py-1" style="font-size: 1.5rem; background-color: rgba(115, 156, 74, 0.2); color:#739C4A"></i>
                        @endif
                    </div>
                    <div class="me-3" style="width: 85%">
                        <h6 class="mb-0">{{$a['user']}} membuat {{ $a['tipe'] }} baru</h6>
                        <p class="mb-0"><small><td>{{ ucfirst($a['nama']) }}</td></small></p>
                    </div>
                    <div style="width: 10%">
                        <h6 class="text-end">{{ $a['updated_at']->diffForHumans() }}</h6>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection