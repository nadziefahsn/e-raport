@extends('adminlte::page')

@section('title', 'Nilai Capaian Perkembangan')

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <h1 class="m-0">Nilai {{ $namaKategori ?? '' }} </h1>
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
        <li class="breadcrumb-item active">Nilai {{ $namaKategori ?? '' }}</li>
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

    .table-scroll-wrapper {
        overflow-x: auto;
        width: 100%;
    }

    .table-capaian {
        width: max-content;
        min-width: 100%;
    }

    .col-no {
        width: 55px;
        min-width: 55px;
    }

    .col-siswa {
        width: 240px;
        min-width: 240px;
    }

    .col-indikator {
        width: 95px;
        min-width: 95px;
    }

    .select-nilai {
        min-width: 78px;
        padding-left: 4px;
        padding-right: 20px;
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
</style>

@if(session('success'))
    <div class="alert alert-soft-success alert-dismissible fade show" role="alert">
        <i class="icon fas fa-check mr-1 me-1"></i> {{ session('success') }}
    </div>
@endif

<div>
    <form action="{{ route('hasil-capaian.store', ['kategori' => $kategori]) }}" method="POST">        
        @csrf

        <input type="hidden" name="kategori" value="{{ $kategori }}">

        <div class="card shadow-sm border-0 mb-5">
            <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="card-title fw-bold mb-0">
                    <i class="fas fa-chart-line mr-2"></i> Input Nilai {{ $namaKategori ?? '' }}
                </h5>
            </div>

            <div class="card-body p-4">
                <div class="table-responsive table-scroll-wrapper">
                    <table class="table table-bordered table-hover align-middle mb-0 table-capaian">
                        <thead class="text-white text-center" style="background-color: #17a2b8;">
                            <tr>
                                <th rowspan="2" class="align-middle col-no sticky-col-no">No</th>
                                <th rowspan="2" class="align-middle col-siswa sticky-col-siswa">Nama Siswa</th>
                                <th colspan="{{ $rencanaIndikator->count() }}" class="align-middle">Indikator</th>
                            </tr>
                            <tr>
                                @foreach($rencanaIndikator as $rencana)
                                    <th class="text-center col-indikator" data-toggle="tooltip" data-placement="bottom"
                                        title="{{ $rencana->indikator->deskripsi ?? $rencana->indikator->nama_indikator ?? 'Tidak ada deskripsi' }}">
                                        {{ $rencana->indikator->kode ?? '-' }}
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($anggotaKelas as $index => $item)
                            <tr>
                                <td class="text-center col-no sticky-col-no">{{ $loop->iteration }}</td>
                                <td class="col-siswa sticky-col-siswa">{{ $item->siswa->nama_siswa ?? '-' }}</td>

                                @foreach($rencanaIndikator as $rencana)
                                    @php
                                        $nilaiCapaian = $item->hasilCapaian->first(function ($hasil) use ($rencana) {
                                            return $hasil->indikator_id == $rencana->indikator_id;
                                        });
                                        $selectedValue = old('nilai.' . $item->id . '.' . $rencana->indikator_id, $nilaiCapaian ? $nilaiCapaian->nilai : '');

                                        $teksCekSkl = ($rencana->indikator->kode ?? '') . ' '
                                                    . ($rencana->indikator->deskripsi ?? '') . ' '
                                                    . ($rencana->indikator->nama_indikator ?? '') . ' '
                                                    . ($rencana->indikator->elemen->nama_elemen ?? '') . ' '
                                                    . ($rencana->indikator->aspek->nama_aspek ?? '');
                                        $isSkl = stripos($teksCekSkl, 'skl') !== false;
                                    @endphp
                                    <td class="text-center col-indikator">
                                        <select name="nilai[{{ $item->id }}][{{ $rencana->indikator_id }}]" class="form-control text-center form-control-sm select-nilai mx-auto">
                                            <option value="" {{ $selectedValue == '' ? 'selected' : '' }}></option>
                                            @if($isSkl)
                                                <option value="T" {{ $selectedValue == 'T' ? 'selected' : '' }}>Tampak</option>
                                                <option value="TT" {{ $selectedValue == 'TT' ? 'selected' : '' }}>Tidak Tampak</option>
                                            @else
                                                <option value="BB" {{ $selectedValue == 'BB' ? 'selected' : '' }}>BB</option>
                                                <option value="MB" {{ $selectedValue == 'MB' ? 'selected' : '' }}>MB</option>
                                                <option value="BSH" {{ $selectedValue == 'BSH' ? 'selected' : '' }}>BSH</option>
                                                <option value="BSB" {{ $selectedValue == 'BSB' ? 'selected' : '' }}>BSB</option>
                                            @endif
                                        </select>
                                    </td>
                                @endforeach
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ 2 + max(1, $rencanaIndikator->count()) }}" class="text-center py-4 text-muted">
                                    Data anggota kelas belum tersedia atau guru belum dipilih.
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
    .table tbody td {
        font-weight: normal !important;
    }
    
    .table thead th {
        font-weight: normal !important;
    }
</style>
@stop

@section('js')
<script>
    $(function () {
        $('[data-toggle="tooltip"]').tooltip()
    })
</script>
@stop