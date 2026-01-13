@extends('layout')
@section('title', 'Catatan')
@section('content')
<!--Content Header-->
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12 d-flex justify-content-between">
                    <div>   
                        <h2 class="mb-0">Catatan</h2>
                        <p class="mb-0 text-muted">Kelola catatan untuk organisasi, lomba, event, kuliah, dan lainnya</p>
                    </div>
                    <div>
                        <a class="btn rounded-3 py-1 px-2 text-white" data-bs-toggle="modal" data-bs-target="#modalTambahCatatan" style="background-color: #575BA6">+ &nbsp; Tambah Catatan</a>
                    </div>
            </div>
        </div>
    </div>
</div>
<div class="app-content">
    <div class="container-fluid">
        <div class="row gap-3">
            @forelse($catatan as $i => $c) 
                <div class="card mb-3 col-md-4 col-sm-12">
                    <div class="card-body py-2 px-2">
                        <div class="d-flex justify-content-between mt-2">
                            <div class="align-middle">
                                <p class="px-3 py-1 bg-secondary text-white rounded-3" style="font-size: 0.5rem">{{$c->kategori}}</p>
                            </div>
                            <div class="float-end">
                                <a class="btn btn-primary btn-sm rounded-3" data-bs-toggle="modal" data-bs-target="#modalEditcatatan{{ $c->id }}"><i class="bi bi-pencil"></i></a>
                                <a href="{{route('deleteCatatan', $c->id)}}" class="btn btn-danger btn-sm rounded-3"><i class="bi bi-trash"></i></a>
                            </div>
                        </div>
                        <div class="mt-2">
                            <h4>{{$c->judul}}</h4>
                        </div>
                        <div class="mt-1" style="min-height: 10vh">
                            <p>{{$c->isi_catatan}}</p>
                        </div>
                        <div class="border-bottom">
                            @if($c->file)
                                {{basename($c->file)}}
                                <a href="{{ asset('storage/'.$c->file) }}" target="_blank" class="ms-1 me-1 text-decoration-none"><i class="bi bi-eye text-primary"></i></a>
                                <a href="{{ asset('storage/tugas/'.$c->file) }}" download class="text-decoration-none"><i class="bi bi-download text-success"></i></a>
                            @endif
                        </div>
                        <div class="mb-2">
                            <small class="text-muted">{{$c->created_at->format('d M Y')}}</small>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center mt-5">
                    <h4>Belum Ada Catatan</h4>
                    <small>klik tombol "Tambah catatan" untuk menambahkan catatan</small>
                </div>
            @endforelse
            @foreach($catatan as $i => $c)
                    @include('user.catatan.edit')
            @endforeach
        </div>
    </div>
</div>
@include('user.catatan.tambah')
@endsection
