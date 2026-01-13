@extends('layout')
@section('title', 'Tugas')
@section('content')
<!--Content Header-->
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="d-flex gap-2 align-items-center">
                    <div>
                        <a href="{{route('tugas.home')}}">
                            <i class="bi bi-arrow-bar-left text-black" style="font-size: 1.5rem"></i>
                        </a>
                    </div>
                    <div class="">
                        <h2 class="mb-0">{{ $m_id->nama_mata_kuliah }}</h2>
                        <p class="mb-0 text-muted">{{$m_id->nama_dosen}}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="card mb-3 col-sm-12">
                <div class="card-body py-3 px-4">
                    <div class="py-3 d-flex justify-content-between">
                        <h5>Tugas</h5>
                        <a class="btn rounded-3 py-1 px-2 text-white" data-bs-toggle="modal" data-bs-target="#modalTambahTugas" style="background-color: #575BA6">+ &nbsp; Tambah Tugas</a>
                    </div>
                    <table class="table table-sm mt-3">
                        <thead>
                            <tr>
                                <th class="table-warning" style="width: 40%">Nama Tugas</th>
                                <th class="table-warning" style="width: 10%">Status_Tugas</th>
                                <th class="table-warning" style="width: 40%">File</th>
                                <th class="table-warning text-center" style="width: 10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tugas as $i => $t)
                                <tr>
                                    <td class="align-middle text-wrap" style="width: 40%">{{ $t->judul }}</td>
                                    <td class="align-middle" style="width: 10%">
                                        @if($t->status == 'selesai')
                                            <span class="badge bg-success">Selesai</span>
                                        @else
                                            <span class="badge bg-danger">Belum Selesai</span>
                                        @endif
                                    </td>
                                    <td class="align-middle text-wrap" style="width: 40%">
                                        @if($t->file)
                                            {{basename($t->file)}}
                                            <a href="{{ asset('storage/'.$t->file) }}" target="_blank" class="ms-1 me-1 text-decoration-none"><i class="bi bi-eye text-primary"></i></a>
                                            <a href="{{ asset('storage/'.$t->file) }}" download class="text-decoration-none"><i class="bi bi-download text-success"></i></a>
                                        @else
                                            <span class="text-muted">Tidak ada file</span>
                                        @endif
                                    </td>
                                    <td class="d-flex gap-2 align-middle justify-content-center">
                                        <a class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditTugas{{ $t->id }}"><i class="bi bi-pencil"></i></a>
                                        <a href="{{route('tugas.deleteTugas', $t->id)}}" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">
                                        Belum ada tugas
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
            @foreach($tugas as $i => $t)
                    @include('user.tugas.tugas.edit')
            @endforeach
        </div>
    </div>
</div>
@include('user.tugas.tugas.tambah')
@endsection
