@extends('layout')
@section('title', 'Dashboard')
@section('content')
<!--Content Header-->
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="d-flex justify-content-between">
                    <div class="">
                        <h2 class="mb-0">Kelola Pengguna</h2>
                        <p class="mb-0 text-muted">Kelola data pengguna dalam sistem.</p>
                    </div>
                    <div>
                        <a class="btn rounded-3 py-1 px-2 text-white" data-bs-toggle="modal" data-bs-target="#modalTambahUser" style="background-color: #575BA6">+ &nbsp; Tambah User Baru</a>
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
                <div class="card-body py-3 px-2">
                    <h5>Informasi User</h5>
                    <table class="table table-sm mt-3">
                        <thead>
                            <tr>
                                <th class="table-warning">Nama</th>
                                <th class="table-warning">email</th>
                                <th class="table-warning">Status</th>
                                <th class="table-warning">tanggal Bergabung</th>
                                <th class="table-warning text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($user as $i => $t)
                                <tr class="{{$t->id == Auth::id() ? "fw-bold" : ""}}">
                                    <td class="align-middle text-wrap">{{ $t->name }}</td>
                                    <td class="align-middle text-wrap">{{ $t->email }}</td>
                                    <td class="align-middle">
                                        @if($t->is_admin == 'tidak')
                                            <span class="badge bg-success">User</span>
                                        @else
                                            <span class="badge bg-warning text-black">Admin</span>
                                        @endif
                                    </td>
                                    <td class="align-middle text-wrap">{{ $t['created_at']->format('d M Y') }}</td>
                                    <td class="d-flex gap-2 align-middle justify-content-center">
                                        <a class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditUser{{ $t->id }}"><i class="bi bi-pencil"></i></a>
                                        @if($t->id == Auth::id())
                                            
                                        @else   
                                            <a href="{{route('deleteUserAdmin', $t->id)}}" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></a>
                                        @endif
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
                    @foreach($user as $i => $t)
                        @include('admin.user.edit')
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@include('admin.user.tambah')
@endsection