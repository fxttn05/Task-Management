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
                        <p class="mb-0 ms-3 text-muted">Halo! Yuk kelola tugas dan catatanmu dengan lebih terorganisir</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-sm-6 col-md-6">
                <div class="info-box text-white" style="background-color:#575BA6">
                    <span class="info-box-icon">
                        <span class="info-box-number">{{$totalTugas}}</span>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Tugas</span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-6">
                <div class="info-box text-white" style="background-color:#86B05D">
                    <span class="info-box-icon">
                        <span class="info-box-number">{{$catatan}}</span>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Catatan</span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-6">
                <div class="info-box text-white" style="background-color:#E7C58A">
                    <span class="info-box-icon">
                        <span class="info-box-number">{{$tugasSelesai}}</span>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Tugas yang sudah selesai</span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-6">
                <div class="info-box text-white" style="background-color:#C77974">
                    <span class="info-box-icon">
                        <span class="info-box-number">{{$tugasBelum}}</span>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Tugas yang belum selesai</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection