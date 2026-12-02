@extends('adminlte::page')

@section('title', 'Data Sikap Mulia')

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <h1 class="m-0">Data Sikap Mulia</h1>
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="{{ url('/guru/dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Data Sikap Mulia</li>
    </ol>
</div>
@stop

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm border-0 mb-5">
                <div class="card-header bg-white py-3 px-4">
                    <h3 class="card-title fw-bold mb-1">
                        <i class="fas fa-award mr-2 text-info"></i> Sikap Mulia
                    </h3>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="text-white text-center" style="background-color:#17a2b8;">
                                <tr>
                                    <th style="width: 5%;">No</th>
                                    <th style="width: 12%;">Kode</th>
                                    <th style="width: 23%;">Kategori Sikap</th>
                                    <th>Indikator Sikap</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sikapMulias as $index => $item)
                                    <tr>
                                        <td class="text-center align-middle">{{ $index + 1 }}</td>
                                        <td class="text-center align-middle">{{ $item->kode ?? '-' }}</td>
                                        <td class="align-middle">{{ $item->sikap->nama_sikap ?? $item->sikap->sikap ?? '-' }}</td>
                                        <td class="align-middle">{{ $item->indikator_sikap ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            Data sikap mulia belum tersedia.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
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