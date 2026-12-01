@extends('adminlte::page')

@section('title', 'Kesehatan Mulut')

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <h1 class="m-0">Kesehatan Mulut</h1>
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
        <li class="breadcrumb-item active">Kesehatan Mulut</li>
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

<div class="container-fluid">

    @if(session('success'))
                <div class="alert alert-soft-success alert-dismissible fade show" role="alert">
                    <i class="icon fas fa-check mr-1 me-1"></i> {{ session('success') }}
                </div>
    @endif


    <form action="{{ route('mulut.update', 1) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card shadow-sm border-0 mb-5">
            <div class="card-header bg-white py-3 px-4">
                <h5 class="card-title fw-bold mb-1">
                    <i class="fas fa-smile-beam mr-2"></i> Input Kesehatan Mulut
                </h5>
            </div>

            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="text-white text-center" style="background-color:#17a2b8;">
                            <tr>
                                <th style="width:5%;">No</th>
                                <th>Nama Siswa</th>
                                <th style="width:15%;">Kondisi Mulut</th>
                                <th style="width:20%;">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($kesehatanMuluts as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $item->siswa->nama_siswa ?? '-' }}</td>

                                <input type="hidden" name="anggota_kelas_id[]" value="{{ $item->id }}">

                                <td>
                                    <select name="kesehatan_mulut[]" class="form-control">
                                        <option value="" {{ !$item->kesehatanMulut ? 'selected' : '' }}></option>
                                        <option value="Baik" {{ ($item->kesehatanMulut->kesehatan_mulut ?? '') == 'Baik' ? 'selected' : '' }}>Baik</option>
                                        <option value="Kurang baik" {{ ($item->kesehatanMulut->kesehatan_mulut ?? '') == 'Kurang baik' ? 'selected' : '' }}>Kurang baik</option>
                                    </select>
                                </td>

                                <td>
                                    <input type="text" name="keterangan[]" value="{{ $item->kesehatanMulut->keterangan ?? '' }}" class="form-control">
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Data anggota kelas belum tersedia.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer bg-white text-right py-3 px-4">
                <button type="submit" class="btn btn-info text-white px-4">
                    <i class="fas fa-save mr-1"></i> Simpan
                </button>
            </div>
        </div>
    </form>
</div>
@stop

@include('layouts.footer')

@section('css')
<style>
    .table tbody td { font-weight: normal !important; }
    .table thead th { font-weight: 600 !important; }
</style>
@stop

@section('js')
@stop