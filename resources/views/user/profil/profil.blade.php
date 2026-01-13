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
                    <div class="py-3 d-flex justify-content-between border-bottom">
                        <h5>Informasi Profil</h5>
                        <a href="{{route('editProfil')}}" class="button px-3 py-2 rounded text-black fw-light text-decoration-none" style="background-color: #F7E6D4">
                            <i class="bi bi-pencil-square"></i> &nbsp;Edit profil
                        </a>
                    </div>
                    <div class="d-flex d-flex flex-column gap-3 my-2">

                        <div class="p-3 rounded-3 d-flex align-items-center gap-4" style="background-color: rgba(247, 230, 212, 0.3)">
                            <div class="py-2 px-3 d-flex justify-content-center align-items-center rounded-3" style="background-color: #575BA6">
                                <i class="bi bi-person text-white m-auto" style="font-size: 2rem"></i>
                            </div>
                            <div class="lh-1">
                                <p class="fw-normal fs-5" style="opacity: 60%">Nama</p>
                                <p class="mb-0 fw-light fs-6">{{$profile->name}}</p>
                            </div>
                        </div>

                        <div class="p-3 rounded-3 d-flex align-items-center gap-4" style="background-color: rgba(247, 230, 212, 0.3)">
                            <div class="py-2 px-3 d-flex justify-content-center align-items-center rounded-3" style="background-color: #575BA6">
                                <i class="bi bi-envelope text-white m-auto" style="font-size: 2rem"></i>
                            </div>
                            <div class="lh-1">
                                <p class="fw-normal fs-5" style="opacity: 60%">Email</p>
                                <p class="mb-0 fw-light fs-6">{{$profile->email}}</p>
                            </div>
                        </div>

                        <div class="p-3 rounded-3 d-flex align-items-center gap-4" style="background-color: rgba(247, 230, 212, 0.3)">
                            <div class="py-2 px-3 d-flex justify-content-center align-items-center rounded-3" style="background-color: #86B05D">
                                <i class="bi bi-hash text-white m-auto" style="font-size: 2rem"></i>
                            </div>
                            <div class="lh-1">
                                <p class="fw-normal fs-5" style="opacity: 60%">NPM</p>
                                <p class="mb-0 fw-light fs-6">{{$profile->npm != null ? $profile->npm : 'Silahkan isi NPM'}}</p>
                            </div>
                        </div>

                        <div class="p-3 rounded-3 d-flex align-items-center gap-4" style="background-color: rgba(247, 230, 212, 0.3)">
                            <div class="py-2 px-3 d-flex justify-content-center align-items-center rounded-3" style="background-color: #E7C58A">
                                <i class="bi bi-book text-white m-auto" style="font-size: 2rem"></i>
                            </div>
                            <div class="lh-1">
                                <p class="fw-normal fs-5" style="opacity: 60%">Program Studi</p>
                                <p class="mb-0 fw-light fs-6">{{$profile->program_studi != null ? $profile->program_studi : 'Silahkan isi Program Studi'}}</p>
                            </div>
                        </div>

                        <div class="p-3 rounded-3 d-flex align-items-center gap-4" style="background-color: rgba(247, 230, 212, 0.3)">
                            <div class="py-2 px-3 d-flex justify-content-center align-items-center rounded-3" style="background-color: #C77974">
                                <i class="bi bi-calendar text-white m-auto" style="font-size: 2rem"></i>
                            </div>
                            <div class="lh-1">
                                <p class="fw-normal fs-5" style="opacity: 60%">Semester</p>
                                <p class="mb-0 fw-light fs-6">{{$profile->semester != null ? $profile->semester : 'Silahkan isi Semester'}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection