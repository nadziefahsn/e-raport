@extends('adminlte::page')

@section('title', 'Informasi Sekolah')

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <h1 class="m-0">Profil Sekolah</h1>
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item">
            <a href="#">Dashboard</a>
        </li>
        <li class="breadcrumb-item active">
            Profil Sekolah
        </li>
    </ol>
</div>
@stop

@section('content')
<style>
        .alert-soft-success {
        color: #155724;
        background-color: #d4edda;
        border-color: #c3e6cb;
    }
    .alert-soft-success .close {
        color: #155724;
    }
</style>

    @if(session('success'))
                <div class="alert alert-soft-success alert-dismissible fade show" role="alert">
                    <i class="icon fas fa-check mr-1 me-1"></i> {{ session('success') }}
                </div>
    @endif
    
    @if ($sekolah)
        <form action="{{ route('sekolah.update', $sekolah->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
    @else
        <form action="{{ route('sekolah.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
    @endif
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                Profil Sekolah
            </h3>
        </div>
        <div class="card-body">
            <div class="form-group row ">
                <label class="col-md-2 col-form-label"  >
                    Nama Sekolah
                </label>
                <div class="col-md-10">
                    <x-adminlte-input type="text" name="nama_sekolah" class="form-control"
                    value="{{ old('nama_sekolah', $sekolah->nama_sekolah ?? '') }}"/>
                    @error('nama_sekolah') <div class="form-text"> {{ $message }} </div>@enderror
                </div>
            </div>
            <div class="form-group row">
                <label class="col-md-2 col-form-label">
                    NPSN
                </label>
                <div class="col-md-10">
                    <x-adminlte-input type="number" name="npsn" class="form-control"
                    value="{{ old('npsn', $sekolah->npsn ?? '') }}"/>
                    @error('npsn') <div class="form-text text-danger"> {{ $message }} </div>@enderror
                </div>
            </div>
            <div class="form-group row">
                <label class="col-md-2 col-form-label">
                    Alamat
                </label>
                <div class="col-md-10">
                    <x-adminlte-input type="text" name="alamat" class="form-control"
                    value="{{ old('alamat', $sekolah->alamat ?? '') }}"/>
                    @error('alamat') <div class="form-text text-danger"> {{ $message }} </div>@enderror
                </div>
            </div>
            <div class="form-group row">
                <label class="col-md-2 col-form-label">
                    Kode
                </label>
                <div class="col-md-10">
                    <x-adminlte-input type="number" name="kode" class="form-control"
                    value="{{ old('kode', $sekolah->kode ?? '') }}"/>
                    @error('kode') <div class="form-text text-danger"> {{ $message }} </div>@enderror
                </div>
            </div>
            <div class="form-group row">
                <label class="col-md-2 col-form-label">
                    Telepon
                </label>
                <div class="col-md-10">
                    <x-adminlte-input type="number" name="telepon" class="form-control"
                    value="{{ old('telepon', $sekolah->telepon ?? '') }}"/>
                    @error('telepon') <div class="form-text text-danger"> {{ $message }} </div>@enderror
                </div>
            </div>
            <div class="form-group row">
                <label class="col-md-2 col-form-label">
                    Desa
                </label>
                <div class="col-md-10">
                    <x-adminlte-input type="text" name="desa" class="form-control"
                    value="{{ old('desa', $sekolah->desa ?? '') }}"/>
                    @error('desa') <div class="form-text text-danger"> {{ $message }} </div>@enderror
                </div>
            </div>
            <div class="form-group row">
                <label class="col-md-2 col-form-label">
                    Kecamatan
                </label>
                <div class="col-md-10">
                    <x-adminlte-input type="text" name="kecamatan" class="form-control"
                    value="{{ old('kecamatan', $sekolah->kecamatan ?? '') }}"/>
                    @error('kecamatan') <div class="form-text text-danger"> {{ $message }} </div>@enderror
                </div>
            </div>    
            <div class="form-group row">
                <label class="col-md-2 col-form-label">
                     Kabupaten
                </label>
                <div class="col-md-10">
                    <x-adminlte-input type="text" name="kabupaten" class="form-control"
                    value="{{ old('kabupaten', $sekolah->kabupaten ?? '') }}"/>
                    @error('kabupaten') <div class="form-text text-danger"> {{ $message }} </div>@enderror
                </div>
            </div>
            <div class="form-group row">
                <label class="col-md-2 col-form-label">
                    Provinsi
                </label>
                <div class="col-md-10">
                    <x-adminlte-input type="text" name="provinsi" class="form-control"
                    value="{{ old('provinsi', $sekolah->provinsi ?? '') }}"/>
                    @error('provinsi') <div class="form-text text-danger"> {{ $message }} </div>@enderror
                </div>
            </div>
            <div class="form-group row">
                <label class="col-md-2 col-form-label"></label>
                <div class="col-md-10">
                    <button type="submit" class="btn btn-primary mt-2">
                        Simpan
                    </button>
                </div>       
            </div>
        </div>
    </div>
</form>
@stop

@include('layouts.footer')

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    <script> console.log("Hi, I'm using the Laravel-AdminLTE package!"); </script>
@stop
