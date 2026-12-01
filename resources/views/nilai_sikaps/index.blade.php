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

    <form action="{{ route('nilai-sikap.store') }}" method="POST">
    @csrf
    <input type="hidden" name="guru_id" value="{{ $guruId }}">

        <div class="card shadow-sm border-0 mb-5">
            <div class="card-header bg-white py-3 px-4">
                <h5 class="card-title fw-bold mb-1">
                    <i class="fas fa-check-square mr-2"></i> Input Nilai Sikap Mulia (Kelas: {{ $kelas->rombel ?? '-' }})
                </h5>
            </div>

            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="text-white text-center" style="background-color: #17a2b8;">
                            <tr>
                                <th rowspan="2" class="align-middle" style="width: 5%;">No</th>
                                <th rowspan="2" class="align-middle" style="min-width: 250px;">Nama Siswa</th>
                                <th colspan="{{ $sikapMulias->count() }}" class="align-middle">Indikator Sikap Mulia</th>
                            </tr>
                            <tr>
                                @foreach($sikapMulias as $sikap)
                                    <th class="text-center" data-toggle="tooltip" data-placement="bottom"
                                        title="{{ $sikap->indikator_sikap ?? 'Tidak ada indikator' }}">
                                        {{ $sikap->kode ?? '-' }}
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($anggotaKelas as $index => $item)
                            <tr>
                                <td class="text-center align-middle">{{ $loop->iteration }}</td>
                                <td class="align-middle">{{ $item->siswa->nama_siswa ?? '-' }}</td>

                                @foreach($sikapMulias as $sikap)
                                    @php
                                        $nilaiSiswa = $item->nilaiSikapMulia->first(function ($itemNilai) use ($sikap) {
                                            return $itemNilai->sikap_mulia_id == $sikap->id;
                                        });
                                        $isChecked = old('nilai.' . $item->id . '.' . $sikap->id, $nilaiSiswa ? $nilaiSiswa->nilai : 0);
                                    @endphp
                                    <td class="text-center align-middle">
                                        <input type="hidden" name="nilai[{{ $item->id }}][{{ $sikap->id }}]" value="0">
                                        <input type="checkbox" name="nilai[{{ $item->id }}][{{ $sikap->id }}]" value="1" {{ $isChecked ? 'checked' : '' }} style="width: 18px; height: 18px; cursor: pointer;">
                                    </td>
                                @endforeach
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ 2 + $sikapMulias->count() }}" class="text-center py-4 text-muted">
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
    .table tbody td {
        font-weight: normal !important;
        vertical-align: middle !important;
    }
    .table thead th {
        font-weight: 600 !important;
        vertical-align: middle !important;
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