@extends('adminlte::page')

@section('title', 'Nilai Hafalan')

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
</style>

    @if(session('success'))
                <div class="alert alert-soft-success alert-dismissible fade show" role="alert">
                    <i class="icon fas fa-check mr-1 me-1"></i> {{ session('success') }}
                </div>
    @endif

<div>
    <form action="{{ route('nilai-hafalan.store') }}" method="POST">
    @csrf
        <input type="hidden" name="kategori" value="{{ $kategori }}">
        <input type="hidden" name="guru_id" value="{{ $guruId }}">

        <div class="card shadow-sm border-0 mb-5">
            <div class="card-header bg-white py-3 px-4">
                <h5 class="card-title fw-bold mb-1">
                    <i class="fas fa-book-open mr-2"></i> Input Nilai {{ $namaKategori ?? '' }}
                </h5>
            </div>

            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="text-white text-center" style="background-color: #17a2b8;">
                            <tr>
                                @if($kategori === 'tahsin')
                                    <th class="align-middle" style="width: 5%;">No</th>
                                    <th class="align-middle" style="min-width: 250px;">Nama Siswa</th>
                                    <th class="align-middle" style="width: 180px;">Jilid</th>
                                    <th class="align-middle" style="width: 200px;">Halaman / Surah</th>
                                    <th class="align-middle" style="width: 150px;">Nilai</th>
                                @else
                                    <th rowspan="2" class="align-middle" style="width: 5%;">No</th>
                                    <th rowspan="2" class="align-middle" style="min-width: 250px;">Nama Siswa</th>
                                    <th colspan="{{ max(1, $masterHafalan->count()) }}" class="align-middle">Materi</th>
                                @endif
                            </tr>
                            @if($kategori !== 'tahsin')
                            <tr>
                                @foreach($masterHafalan as $materi)
                                    @php
                                        if ($kategori === 'praktik-ibadah') {
                                            $labelHeader = $materi->materi->kode ?? '-';
                                            $titleTooltip = $materi->materi->capaianHafalan->capaian_hafalan ?? $materi->materi->nama_materi ?? 'Tidak ada nama materi';
                                        } else {
                                            $labelHeader = $materi->materi->kode ?? '-';
                                            $titleTooltip = $materi->materi->nama_materi ?? 'Tidak ada nama materi';
                                        }
                                    @endphp
                                    <th class="text-center" @if($titleTooltip) data-toggle="tooltip" data-placement="bottom" title="{{ $titleTooltip }}" @endif>
                                        {{ $labelHeader }}
                                    </th>
                                @endforeach
                            </tr>
                            @endif
                        </thead>
                        <tbody>
                            @forelse ($anggotaKelas as $index => $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $item->siswa->nama_siswa ?? '-' }}</td>

                                @if($kategori === 'tahsin')
                                    @php
                                        $nilaiTahsinExist = $item->nilaiHafalan->first(function($nh) {
                                            return !empty($nh->jilid) || !empty($nh->halaman) || !empty($nh->materi_id);
                                        });
                                        $selectedJilid = old('tahsin_jilid.' . $item->id, $nilaiTahsinExist->jilid ?? '');
                                        $selectedHalaman = old('tahsin_halaman.' . $item->id, $nilaiTahsinExist->halaman ?? '');
                                        $selectedNilaiTahsin = old('tahsin_nilai.' . $item->id, $nilaiTahsinExist->nilai ?? '');
                                    @endphp
                                    <td>
                                        <select name="tahsin_jilid[{{ $item->id }}]" class="form-control form-control-sm">
                                            <option value="" {{ $selectedJilid == '' ? 'selected' : '' }}></option>
                                            <option value="Jilid 1A" {{ $selectedJilid == 'Jilid 1A' ? 'selected' : '' }}>Jilid 1A</option>
                                            <option value="Jilid 1B" {{ $selectedJilid == 'Jilid 1B' ? 'selected' : '' }}>Jilid 1B</option>
                                            <option value="Jilid Pra TK" {{ $selectedJilid == 'Jilid Pra TK' ? 'selected' : '' }}>Jilid Pra TK</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" name="tahsin_halaman[{{ $item->id }}]" value="{{ $selectedHalaman }}" class="form-control form-control-sm" placeholder="">
                                    </td>
                                    <td class="text-center">
                                        <select name="tahsin_nilai[{{ $item->id }}]" class="form-control text-center form-control-sm">
                                            <option value="" {{ $selectedNilaiTahsin == '' ? 'selected' : '' }}></option>
                                            <option value="BB" {{ $selectedNilaiTahsin == 'BB' ? 'selected' : '' }}>BB</option>
                                            <option value="MB" {{ $selectedNilaiTahsin == 'MB' ? 'selected' : '' }}>MB</option>
                                            <option value="BSH" {{ $selectedNilaiTahsin == 'BSH' ? 'selected' : '' }}>BSH</option>
                                            <option value="BSB" {{ $selectedNilaiTahsin == 'BSB' ? 'selected' : '' }}>BSB</option>
                                        </select>
                                    </td>
                                @else
                                    @foreach($masterHafalan as $materi)
                                        @php
                                            $materiId = $materi->materi_id;
                                            $nilaiExist = $item->nilaiHafalan->first(function ($nh) use ($materiId) {
                                                return $nh->materi_id == $materiId;
                                            });
                                            $selectedValue = old('nilai.' . $item->id . '.' . $materiId, $nilaiExist ? $nilaiExist->nilai : '');
                                        @endphp
                                        <td class="text-center">
                                            <select name="nilai[{{ $item->id }}][{{ $materiId }}]" class="form-control text-center form-control-sm">
                                                <option value="" {{ $selectedValue == '' ? 'selected' : '' }}></option>
                                                <option value="BB" {{ $selectedValue == 'BB' ? 'selected' : '' }}>BB</option>
                                                <option value="MB" {{ $selectedValue == 'MB' ? 'selected' : '' }}>MB</option>
                                                <option value="BSH" {{ $selectedValue == 'BSH' ? 'selected' : '' }}>BSH</option>
                                                <option value="BSB" {{ $selectedValue == 'BSB' ? 'selected' : '' }}>BSB</option>
                                            </select>
                                        </td>
                                    @endforeach
                                @endif
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ $kategori === 'tahsin' ? 5 : (2 + max(1, $masterHafalan->count())) }}" class="text-center py-4 text-muted">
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