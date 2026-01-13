@extends('layout')
@section('title', 'Profile')
@section('content')
<!--Content Header-->
<div class="app-content-header">
    <div class="container-fluid">
        <div class="w-75 me-auto ms-auto">
            <h2 class="mb-0">Profil</h2>
            <p class="mb-0 text-muted">Lihat dan Kelola Profil anda</p>
        </div>
    </div>
</div>
<div class="app-content">
    <div class="container-fluid">
        <div class="card w-75 me-auto ms-auto mb-5">
            <div class="card">
                <div class="card-body py-3 px-5">
                    <div class=" py-3 border-bottom">
                        <h5>Informasi Profil</h5>
                    </div>
                    <form class="needs-validation" novalidate action="{{route('profilEdit')}}" method="post">
                        @csrf
                        <div class="py-3">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label">Nama</label>
                                    <input type="text" class="form-control" name="name" value="{{$profile->name}}" required />
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" value="{{$profile->email}}"required />
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">NPM</label>
                                    <input type="text" class="form-control" name="npm" value="{{$profile->npm}}"required />
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Program Studi</label>
                                    <input type="text" class="form-control" name="program_studi" value="{{$profile->program_studi}}"required />
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Semester</label>
                                    <input type="text" class="form-control" name="semester" value="{{$profile->semester}}"required />
                                </div>
                            </div>
                        </div>
                        <div class="py-3 d-flex justify-content-end gap-2">
                            <a href="{{route('profil')}}" class="button py-2 px-3 rounded-3 text-decoration-none text-black" style="background-color: #F7E6D4">Kembali ke profil</a>
                            <button class="btn text-white" style="background-color: #575BA6" type="submit">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card w-75 me-auto ms-auto mb-5">
            <div class="card">
                <div class="card-body py-3 px-5">
                    <div class=" py-3 border-bottom">
                        <h5>Update Password</h5>
                    </div>
                    <form class="needs-validation" novalidate action="{{route('updatePassword')}}" method="post" onsubmit="return confirm('Yakin ingin menyimpan password baru?')">
                        @csrf
                        <div class="py-3">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Password Sekarang</label>
                                    <input type="text" class="form-control" value="{{$profile->password}}" required />
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Masukkan Password baru</label>
                                    <input type="password" class="form-control" name="password" required />
                                </div>

                            </div>
                        </div>
                        <div class="py-3 d-flex justify-content-end gap-2">
                            <button class="btn text-white" style="background-color: #575BA6" type="submit">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
