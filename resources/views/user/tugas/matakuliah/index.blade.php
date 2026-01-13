@extends('layout')
@section('title', 'Mata Kuliah')
@section('content')
<!--Content Header-->
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="d-flex justify-content-between">
                    <div class="">
                        <h2 class="mb-0">Tugas</h2>
                        <p class="mb-0 text-muted">Kelola tugas mata kuliah Anda</p>
                    </div>
                    <div>
                        <a class="btn rounded-3 py-1 px-2 text-white" data-bs-toggle="modal" data-bs-target="#modalTambahMatkul" style="background-color: #575BA6">+ &nbsp; Tambah Matakuliah</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            @foreach($matakuliah as $semester => $items)
                <div class="card mb-3 col-sm-12">
                    <div class="card-body py-3 px-4">
                    
                        <div class="py-3">
                            <h5>Semester {{ $semester }}</h5>
                        </div>
                    
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th class="table-warning">Mata Kuliah</th>
                                    <th class="table-warning">Dosen</th>
                                    <th class="table-warning">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $i => $m)
                                    <tr>
                                        <td class="align-middle" style="width: 40%;"><a href="{{route('tugas.tugas', $m->id)}}" class="text-decoration-none">{{ $m->nama_mata_kuliah }}</a></td>
                                        <td class="align-middle" style="width: 40%;">{{ $m->nama_dosen }}</td>
                                        <td class="d-flex gap-2 align-middle justify-content-center" style="width: 20%;">
                                            <a data-bs-toggle="modal" data-bs-target="#modalEditMatkul{{ $m->id }}" class="btn btn-primary pt-1 pb-0 px-2"> <i class="bi bi-pencil-square"></i></a>
                                            <a href="{{route('tugas.deleteMatakuliah', $m->id)}}" onclick="return confirm('Yakin ingin menghapus mata kuliah ini? Semua tugas di dalamnya akan ikut terhapus!')" class="btn btn-danger pt-1 pb-0 px-2"> <i class="bi bi-trash"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    
                    </div>
                </div>
                @foreach($items as $i => $m)
                    @include('user.tugas.matakuliah.edit')
                @endforeach
            @endforeach
        </div>
    </div>
</div>
@include('user.tugas.matakuliah.tambah')
@endsection
