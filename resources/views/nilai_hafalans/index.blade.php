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

    .table-scroll-wrapper {
        overflow-x: auto;
        width: 100%;
    }

    .table-hafalan {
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

    .col-materi {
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

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="icon fas fa-exclamation-triangle mr-1 me-1"></i> {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="icon fas fa-exclamation-triangle mr-1 me-1"></i> Gagal menyimpan data nilai hafalan:
            <ul class="mb-0 mt-1 pl-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

<div>
    <form id="form-nilai-hafalan" action="{{ route('nilai-hafalan.store') }}" method="POST">
    @csrf
        <input type="hidden" name="kategori" value="{{ $kategori }}">
        <input type="hidden" name="guru_id" value="{{ $guruId }}">
        <input type="hidden" name="kelas_id" value="{{ $kelas->id ?? '' }}">
        <input type="hidden" name="nilai_payload" id="nilai-payload" value="">

        <div class="card shadow-sm border-0 mb-5">
            <div class="card-header bg-white py-3 px-4">
                <h5 class="card-title fw-bold mb-1">
                    <i class="fas fa-book-open mr-2"></i> Input Nilai {{ $namaKategori ?? '' }}
                </h5>
            </div>

            <div class="card-body p-4">
                <div class="table-responsive table-scroll-wrapper">
                    <table class="table table-bordered table-hover align-middle mb-0 table-hafalan">
                        <thead class="text-white text-center" style="background-color: #17a2b8;">
                            <tr>
                                @if($kategori === 'tahsin')
                                    <th class="align-middle col-no sticky-col-no">No</th>
                                    <th class="align-middle col-siswa sticky-col-siswa">Nama Siswa</th>
                                    <th class="align-middle" style="width: 180px;">Jilid</th>
                                    <th class="align-middle" style="width: 200px;">Halaman / Surah</th>
                                    <th class="align-middle" style="width: 150px;">Nilai</th>
                                @else
                                    <th rowspan="2" class="align-middle col-no sticky-col-no">No</th>
                                    <th rowspan="2" class="align-middle col-siswa sticky-col-siswa">Nama Siswa</th>
                                    <th colspan="{{ max(1, $masterHafalan->count()) }}" class="align-middle">Materi</th>
                                @endif
                            </tr>
                            @if($kategori !== 'tahsin')
                            <tr>
                                @foreach($masterHafalan as $materi)
                                    @php
                                        $labelHeader = $materi->materi->kode ?? '-';
                                        $titleTooltip = $materi->materi->nama_materi ?? 'Tidak ada nama materi';
                                    @endphp
                                    <th class="text-center col-materi" @if($titleTooltip) data-toggle="tooltip" data-placement="top" title="{{ $titleTooltip }}" @endif>
                                        {{ $labelHeader }}
                                    </th>
                                @endforeach
                            </tr>
                            @endif
                        </thead>
                        <tbody>
                            @forelse ($anggotaKelas as $index => $item)
                            <tr>
                                <td class="text-center col-no sticky-col-no">{{ $loop->iteration }}</td>
                                <td class="col-siswa sticky-col-siswa">{{ $item->siswa->nama_siswa ?? '-' }}</td>

                                @if($kategori === 'tahsin')
                                    @php
                                        $tahsinIds = array_map('intval', $tahsinMateriIds ?? []);
                                        $nilaiTahsinExist = $item->nilaiHafalan
                                            ->sortByDesc('id')
                                            ->first(function($nh) use ($tahsinIds) {
                                                return !empty($nh->jilid)
                                                    || !empty($nh->halaman)
                                                    || $nh->materi_id === null
                                                    || in_array((int) $nh->materi_id, $tahsinIds, true);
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
                                            <option value="Jilid 1" {{ $selectedJilid == 'Jilid 1' ? 'selected' : '' }}>Jilid 1</option>
                                            <option value="Jilid 2" {{ $selectedJilid == 'Jilid 2' ? 'selected' : '' }}>Jilid 2</option>
                                            <option value="Jilid 3" {{ $selectedJilid == 'Jilid 3' ? 'selected' : '' }}>Jilid 3</option>
                                            <option value="Jilid 4" {{ $selectedJilid == 'Jilid 4' ? 'selected' : '' }}>Jilid 4</option>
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
                                            $nilaiExist = $item->nilaiHafalan
                                                ->sortByDesc('id')
                                                ->first(function ($nh) use ($materiId) {
                                                    return $nh->materi_id == $materiId;
                                                });
                                            $selectedValue = old('nilai.' . $item->id . '.' . $materiId, $nilaiExist ? $nilaiExist->nilai : '');
                                        @endphp
                                        <td class="text-center col-materi">
                                            <select name="nilai[{{ $item->id }}][{{ $materiId }}]" class="form-control text-center form-control-sm select-nilai mx-auto">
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

    .tooltip {
        z-index: 1080 !important;
    }

    .tooltip .tooltip-inner {
        max-width: 280px !important;
        background-color: #343a40 !important;
        color: #ffffff !important;
        text-align: left !important;
        padding: 10px 14px !important;
        border-radius: 6px !important;
        font-size: 13px !important;
    }
</style>
@stop

@section('js')
<script>
    $(function () {
        $('[data-toggle="tooltip"]').tooltip();

        var $form = $('#form-nilai-hafalan');
        var $submitBtn = $form.find('button[type="submit"]');
        var defaultBtnHtml = $submitBtn.html();
        var isSubmitting = false;

        function getBulkFields() {
            return $form.find('select[name^="nilai["], [name^="tahsin_jilid["], [name^="tahsin_halaman["], [name^="tahsin_nilai["]');
        }

        $form.on('submit', function (e) {
            if (isSubmitting) {
                e.preventDefault();
                return false;
            }

            var kategori = $form.find('input[name="kategori"]').val();
            var $fields = getBulkFields();
            var payload = kategori === 'tahsin'
                ? { tahsin_jilid: {}, tahsin_halaman: {}, tahsin_nilai: {} }
                : { nilai: {} };

            $fields.each(function () {
                if (kategori === 'tahsin') {
                    var tahsinMatch = this.name.match(/^(tahsin_jilid|tahsin_halaman|tahsin_nilai)\[([^\]]+)\]$/);
                    if (tahsinMatch) {
                        payload[tahsinMatch[1]][tahsinMatch[2]] = $(this).val();
                    }
                } else {
                    var nilaiMatch = this.name.match(/^nilai\[([^\]]+)\]\[([^\]]+)\]$/);
                    if (nilaiMatch) {
                        if (!payload.nilai[nilaiMatch[1]]) {
                            payload.nilai[nilaiMatch[1]] = {};
                        }
                        payload.nilai[nilaiMatch[1]][nilaiMatch[2]] = $(this).val();
                    }
                }
            });

            // Kirim seluruh isian dalam satu field JSON agar tidak terpotong batas max_input_vars PHP.
            $('#nilai-payload').val(JSON.stringify(payload));
            $fields.prop('disabled', true);

            isSubmitting = true;
            $submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');
        });

        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                isSubmitting = false;
                $('#nilai-payload').val('');
                getBulkFields().prop('disabled', false);
                $submitBtn.prop('disabled', false).html(defaultBtnHtml);
            }
        });
    });
</script>
@stop