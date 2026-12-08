@extends('adminlte::page')

@section('title', 'Nilai Sikap')

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <h1 class="m-0">Nilai Sikap</h1>
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
        <li class="breadcrumb-item active">Nilai Sikap</li>
    </ol>
</div>
@stop

@section('content')
<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-soft-success alert-dismissible fade show" role="alert">
            <i class="icon fas fa-check mr-1 me-1"></i> {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('nilai-sikap.store') }}" method="POST">
        @csrf
        <input type="hidden" name="guru_id" value="{{ $guruId }}">

        <div class="card shadow-sm border-0 mb-5">
            <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="card-title fw-bold mb-0">
                    <i class="fas fa-check-square mr-2"></i> Input Nilai Sikap Mulia
                </h5>
            </div>

            <div class="card-body p-4">
                <div class="table-responsive table-scroll-wrapper">
                    <table class="table table-bordered table-hover align-middle mb-0 table-sikap">
                        <thead class="text-white text-center" style="background-color: #17a2b8;">
                            <tr>
                                <th rowspan="2" class="align-middle col-no sticky-col-no">No</th>
                                <th rowspan="2" class="align-middle col-siswa sticky-col-siswa">Nama Siswa</th>
                                <th colspan="{{ max(1, $sikapMulias->count()) }}" class="align-middle">Indikator Sikap Mulia</th>
                            </tr>
                            <tr>
                                @foreach($sikapMulias as $sikap)
                                    <th class="text-center col-indikator"
                                        style="cursor: pointer;"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title="{{ optional($sikap->sikap)->nama_sikap ?? 'Sikap' }} - {{ $sikap->indikator_sikap ?? 'Tidak ada indikator' }}">
                                        {{ $sikap->kode ?? '-' }}
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($anggotaKelas as $index => $item)
                            <tr>
                                <td class="text-center align-middle col-no sticky-col-no">{{ $loop->iteration }}</td>
                                <td class="align-middle col-siswa sticky-col-siswa">{{ $item->siswa->nama_siswa ?? '-' }}</td>

                                @foreach($sikapMulias as $sikap)
                                    @php
                                        $nilaiSiswa = $item->nilaiSikapMulia->first(function ($itemNilai) use ($sikap) {
                                            return $itemNilai->sikap_mulia_id == $sikap->id;
                                        });
                                        $isChecked = old('nilai.' . $item->id . '.' . $sikap->id, $nilaiSiswa ? $nilaiSiswa->nilai : 0);
                                    @endphp
                                    <td class="text-center align-middle col-indikator">
                                        <input type="hidden" name="nilai[{{ $item->id }}][{{ $sikap->id }}]" value="0">
                                        <input type="checkbox"
                                               class="checkbox-sikap"
                                               name="nilai[{{ $item->id }}][{{ $sikap->id }}]"
                                               value="1"
                                               {{ $isChecked ? 'checked' : '' }}>
                                    </td>
                                @endforeach
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ 2 + max(1, $sikapMulias->count()) }}" class="text-center py-4 text-muted">
                                    Data anggota kelas atau indikator sikap untuk jenjang ini belum tersedia.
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
    .alert-soft-success {
        color: #155724;
        background-color: #d4edda;
        border-color: #c3e6cb;
    }
    .alert-soft-success .close {
        color: #155724;
    }

    .table tbody td {
        font-weight: normal !important;
        vertical-align: middle !important;
    }
    .table thead th {
        font-weight: 600 !important;
        vertical-align: middle !important;
    }

    .table-scroll-wrapper {
        overflow-x: auto;
        width: 100%;
    }
    .table-sikap {
        width: max-content;
        min-width: 100%;
    }

    .col-no {
        width: 55px;
        min-width: 55px;
    }
    .col-siswa {
        width: 250px;
        min-width: 250px;
    }
    .col-indikator {
        width: 100px;
        min-width: 100px;
    }

    .checkbox-sikap {
        width: 22px;
        height: 22px;
        cursor: pointer;
        accent-color: #17a2b8;
        vertical-align: middle;
    }

    .sticky-col-no {
        position: sticky;
        left: 0;
        z-index: 2;
    }
    .sticky-col-siswa {
        position: sticky;
        left: 55px;
        z-index: 2;
        box-shadow: 2px 0 5px -2px rgba(0, 0, 0, 0.12);
    }
    thead .sticky-col-no,
    thead .sticky-col-siswa {
        background-color: #17a2b8 !important;
        z-index: 3;
    }
    tbody .sticky-col-no,
    tbody .sticky-col-siswa {
        background-color: #ffffff;
    }
    tbody tr:hover .sticky-col-no,
    tbody tr:hover .sticky-col-siswa {
        background-color: #f2f2f2;
    }

    .tooltip {
        z-index: 9999 !important;
        pointer-events: none !important;
    }
    .tooltip-inner {
        background-color: #212529 !important;
        color: #ffffff !important;
        opacity: 1 !important;
        max-width: 280px;
        padding: 8px 12px;
        font-size: 0.85rem;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
    }
</style>
@stop

@section('js')
<script>
    $(function () {
        $('[data-toggle="tooltip"]').tooltip('dispose').tooltip({
            container: 'body',
            trigger: 'hover',
            boundary: 'window'
        });
    });
</script>
@stop