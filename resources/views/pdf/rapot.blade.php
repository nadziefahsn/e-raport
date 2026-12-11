<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="./asset/invoice_raport.css" rel="stylesheet">
    <style>
        @font-face {
            font-family: 'Amiri';
            src: url("{{ str_replace('\\', '/', public_path('fonts/Amiri-Regular.ttf')) }}") format('truetype');
            font-weight: normal;
            font-style: normal;
        }

        @font-face {
            font-family: 'Amiri';
            src: url("{{ str_replace('\\', '/', public_path('fonts/Amiri-Bold.ttf')) }}") format('truetype');
            font-weight: bold;
            font-style: normal;
        }

        body {
            margin-top: 8mm;
            font-family: 'Times New Roman', Times, serif;
            color: #000;
        }

        .judul-kategori,
        .kategori-title {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11.5pt;
            font-weight: bold;
            text-transform: uppercase;
            color: #000;
            margin-top: 20px;
            margin-bottom: 7px;
            page-break-after: avoid;
            break-after: avoid;
        }

        .subkategori-title {
            font-weight: bold;
            margin-top: 14px;
            margin-bottom: 6px;
            padding-left: 14px;
            page-break-after: avoid;
            break-after: avoid;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            page-break-inside: auto;
        }

        thead {
            display: table-header-group;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        tr {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .keep-together {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .page-break {
            page-break-after: always;
        }

        .table-rapot {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            text-align: center;
            margin-bottom: 22px;
        }

        .table-rapot th,
        .table-rapot td {
            border: 1px solid #000;
            padding: 5px 4px;
            vertical-align: middle;
        }

        .table-rapot th {
            font-weight: bold;
        }

        .table-rapot td.col-justify {
            text-align: justify;
            padding: 5px 8px;
            line-height: 1.38;
        }

        .table-rapot td.col-left {
            text-align: left;
            padding: 5px 8px;
        }

        .table-rapot.table-compact {
            margin-bottom: 18px;
        }

        .table-rapot.table-compact th,
        .table-rapot.table-compact td {
            padding: 3px 6px;
        }

        .table-nested {
            width: 100%;
            border-collapse: collapse;
            border: none;
        }

        .table-nested td {
            border: none !important;
            padding: 0 !important;
            vertical-align: top !important;
            text-align: left !important;
        }

        .thead-sub {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin: 0;
            border: none;
        }

        .thead-sub th {
            border: none !important;
            border-right: 1px solid #000 !important;
            padding: 5px 2px !important;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
        }

        .thead-sub th.last-col {
            border-right: none !important;
        }

        .thead-sub th.thead-sub-top {
            border-right: none !important;
            border-bottom: 1px solid #000 !important;
            padding: 5px 4px !important;
            line-height: 1.25;
        }

        .arabic-hadits {
            font-family: 'Amiri', 'DejaVu Sans', sans-serif;
            font-weight: bold;
            font-style: normal;
            font-size: 13pt;
            text-align: left;
            padding-left: 18px;
            margin: 2px 0;
        }

        .table-meta {
            width: 94%;
            margin: 0 auto 16px auto;
            table-layout: fixed;
            border-collapse: collapse;
        }

        .table-meta td {
            padding: 2px 0;
            vertical-align: top;
        }

        .empty-row {
            text-align: center;
            color: #777;
            font-style: italic;
            padding: 6px !important;
        }
    </style>
</head>
<body>

@php
    $opsiNilai = ['BB', 'MB', 'BSH', 'BSB'];
    $centang   = "<span style=\"font-family: 'DejaVu Sans', sans-serif;\">&#10003;</span>";
    $tglTtd    = isset($tahunAjaranAktif->titimangsa)
        ? \Carbon\Carbon::parse($tahunAjaranAktif->titimangsa)->locale('id')->translatedFormat('d F Y')
        : '-';
@endphp

{{-- ===================== COVER ===================== --}}
<div style="position: relative; width: 100%; height: 24.5cm; margin: 0 0 0 -2.5mm; padding: 0; font-family: 'DejaVu Sans', sans-serif; text-align: center; color: #000;">
    {{-- Zona atas (di atas 10,5 cm dari tepi atas kertas) --}}
    <div style="padding-top: 0.2cm;">
        <img src="{{ public_path('asset/logo_tk.png') }}" alt="Logo Prima Insani" style="width: 4.8cm; height: auto;">
    </div>

    <div style="margin-top: 0.5cm;">
        <h3 style="line-height: 1.55; font-size: 15pt; font-weight: bold; margin: 0; letter-spacing: 0.3px; text-transform: uppercase; color: #000;">
            LAPORAN PERKEMBANGAN SISWA<br>
            TAHUN AJARAN {{ str_replace('/', '-', $tahunAjaranAktif->tahun_ajaran ?? '2026-2027') }}
        </h3>
    </div>

    {{-- Zona tengah 10,5 cm dari atas s/d 10,2 cm dari bawah dikosongkan untuk logo kertas --}}

    {{-- Zona bawah (mulai > 19,5 cm dari atas / dalam 10,2 cm dari bawah) --}}
    <div style="position: absolute; top: 17.0cm; left: 8%; right: 8%; text-align: center;">
        <div style="font-size: 11pt; font-weight: normal; color: #000; margin-bottom: 2px;">
            Nama Peserta Didik
        </div>
        <div style="font-size: 11.5pt; font-weight: bold; color: #000; max-width: 11cm; margin: 0 auto 0.25cm auto; word-wrap: break-word; line-height: 1.3;">
            {{ $anggotaKelas->siswa->nama_siswa ?? '-' }}
        </div>

        <div style="font-size: 11pt; font-weight: normal; color: #000; margin-bottom: 2px;">
            Nomor Induk
        </div>
        <div style="font-size: 11.5pt; font-weight: bold; color: #000; margin-bottom: 0.45cm;">
            {{ $anggotaKelas->siswa->nis ?? '-' }}
        </div>

        <div>
            <img src="{{ public_path('asset/footer.png') }}" alt="Play Group & Taman Kanak-Kanak Islam Plus Prima Insani" style="width: 9.2cm; height: auto;">
        </div>
    </div>
</div>

<div class="page-break"></div>

{{-- ===================== IDENTITAS SEKOLAH ===================== --}}
<div style="position: relative; width: 100%; height: 24.5cm; margin: 0; padding: 0; font-family: 'Times New Roman', Times, serif; text-align: center;">
    {{-- Zona atas (di atas 10,5 cm dari tepi atas kertas) --}}
    <div style="padding-top: 0.4cm;">
        <h3 style="line-height: 1.5; font-size: 20px; font-weight: bold; margin: 0; letter-spacing: 0.5px; text-transform: uppercase;">
            LAPORAN PERKEMBANGAN SISWA<br>
            USIA {{ $usia }} TAHUN<br>
            TAHUN AJARAN {{ str_replace('/', '-', $tahunAjaranAktif->tahun_ajaran ?? '2025-2026') }}
        </h3>
    </div>

    {{-- Zona tengah 10,5 cm dari atas s/d 10,2 cm dari bawah dikosongkan untuk logo kertas --}}

    {{-- Zona bawah (mulai > 19,5 cm dari atas / dalam 10,2 cm dari bawah) --}}
    <div style="position: absolute; top: 17.0cm; left: 0; right: 0;">
        <table class="table-cover" style="width: 410px !important; margin: 0 auto !important; border-collapse: collapse; font-family: 'Times New Roman', Times, serif; font-size: 11.5pt; line-height: 1.4; text-align: left;">
            <tr>
                <td style="width: 140px; padding-bottom: 2px; vertical-align: top;">Nama PAUD</td>
                <td style="width: 12px; padding-bottom: 2px; vertical-align: top;">:</td>
                <td style="padding-bottom: 2px; vertical-align: top;">{{ $sekolah->nama_sekolah ?? '-' }}</td>
            </tr>
            <tr>
                <td style="padding-bottom: 2px; vertical-align: top;">NPSN</td>
                <td style="padding-bottom: 2px; vertical-align: top;">:</td>
                <td style="padding-bottom: 2px; vertical-align: top;">{{ $sekolah->npsn ?? '-' }}</td>
            </tr>
            <tr>
                <td style="vertical-align: top; padding-bottom: 2px;">Alamat</td>
                <td style="vertical-align: top; padding-bottom: 2px;">:</td>
                <td style="padding-bottom: 2px; vertical-align: top;">
                    {{ $sekolah->alamat ?? '-' }}<br>
                    Kode Pos {{ $sekolah->kode_pos ?? '44112' }}<br>
                    Telp. {{ $sekolah->telepon ?? '-' }}
                </td>
            </tr>
            <tr>
                <td style="padding-bottom: 2px; vertical-align: top;">Desa / Kelurahan</td>
                <td style="padding-bottom: 2px; vertical-align: top;">:</td>
                <td style="padding-bottom: 2px; vertical-align: top;">{{ $sekolah->desa ?? '-' }}</td>
            </tr>
            <tr>
                <td style="padding-bottom: 2px; vertical-align: top;">Kecamatan</td>
                <td style="padding-bottom: 2px; vertical-align: top;">:</td>
                <td style="padding-bottom: 2px; vertical-align: top;">{{ $sekolah->kecamatan ?? '-' }}</td>
            </tr>
            <tr>
                <td style="padding-bottom: 2px; vertical-align: top;">Kabupaten</td>
                <td style="padding-bottom: 2px; vertical-align: top;">:</td>
                <td style="padding-bottom: 2px; vertical-align: top;">{{ $sekolah->kabupaten ?? '-' }}</td>
            </tr>
            <tr>
                <td style="padding-bottom: 2px; vertical-align: top;">Provinsi</td>
                <td style="padding-bottom: 2px; vertical-align: top;">:</td>
                <td style="padding-bottom: 2px; vertical-align: top;">{{ $sekolah->provinsi ?? '-' }}</td>
            </tr>
        </table>
    </div>
</div>

<div class="page-break"></div>

{{-- ===================== KETERANGAN DIRI SISWA ===================== --}}
<div class="title">
    <h3>KETERANGAN DIRI SISWA</h3>
</div>

<table class="table-biodata">
    <tr>
        <td width="4%" class="label-bold">1.</td>
        <td width="36%" class="label-bold">Nama Anak Didik</td>
        <td width="60%">: {{ $anggotaKelas->siswa->nama_siswa ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label-bold">2.</td>
        <td class="label-bold">Nomor Induk</td>
        <td>: {{ $anggotaKelas->siswa->nis ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label-bold">3.</td>
        <td class="label-bold">NISN</td>
        <td>: {{ $anggotaKelas->siswa->nisn ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label-bold">4.</td>
        <td class="label-bold">Jenis Kelamin</td>
        <td>: {{ $anggotaKelas->siswa->jk ?? $anggotaKelas->siswa->jenis_kelamin ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label-bold">5.</td>
        <td class="label-bold">Tempat / Tgl. Lahir</td>
        <td>:
            {{ $anggotaKelas->siswa->tempat_lahir ?? '-' }} /
            {{ !empty($anggotaKelas->siswa->tanggal_lahir) ? \Carbon\Carbon::parse($anggotaKelas->siswa->tanggal_lahir)->locale('id')->translatedFormat('d F Y') : '-' }}
        </td>
    </tr>
    <tr>
        <td class="label-bold">6.</td>
        <td class="label-bold">Agama</td>
        <td>: {{ $anggotaKelas->siswa->agama ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label-bold">7.</td>
        <td class="label-bold">Anak Ke</td>
        <td>: {{ $anggotaKelas->siswa->anak_ke_formatted }}</td>
    </tr>
    <tr>
        <td class="label-bold">8.</td>
        <td class="label-bold" colspan="2">Nama Orang Tua/ Wali*</td>
    </tr>
    <tr>
        <td></td>
        <td class="label-bold" style="padding-left: 18px;">a.&nbsp;&nbsp;Ayah</td>
        <td>: {{ $anggotaKelas->siswa->nama_ayah ?? '-' }}</td>
    </tr>
    <tr>
        <td></td>
        <td class="label-bold" style="padding-left: 18px;">b.&nbsp;&nbsp;Ibu</td>
        <td>: {{ $anggotaKelas->siswa->nama_ibu ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label-bold">9.</td>
        <td class="label-bold" colspan="2">Pekerjaan Orang Tua/ Wali*</td>
    </tr>
    <tr>
        <td></td>
        <td class="label-bold" style="padding-left: 18px;">a.&nbsp;&nbsp;Ayah</td>
        <td>: {{ $anggotaKelas->siswa->pekerjaan_ayah ?? '-' }}</td>
    </tr>
    <tr>
        <td></td>
        <td class="label-bold" style="padding-left: 18px;">b.&nbsp;&nbsp;Ibu</td>
        <td>: {{ $anggotaKelas->siswa->pekerjaan_ibu ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label-bold">10.</td>
        <td class="label-bold">Alamat Orang Tua/ Wali*</td>
        <td>: {{ $anggotaKelas->siswa->alamat_ortu ?? $anggotaKelas->siswa->alamat ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label-bold">11.</td>
        <td class="label-bold">Telepon</td>
        <td>: {{ $anggotaKelas->siswa->no_hp ?? $anggotaKelas->siswa->telepon ?? '-' }}</td>
    </tr>
</table>

<table class="footer-biodata">
    <tr>
        <td width="45%" align="left" style="vertical-align: bottom;">
            <div class="foto-box">
                <table>
                    <tr>
                        <td>Pas Foto<br>3X4</td>
                    </tr>
                </table>
            </div>
        </td>
        <td width="55%" class="ttd-box-bio">
            Garut, 16 Juli 2026<br>
            <div>Mengetahui,</div>
            Kepala Taman Kanak–kanak Islam Plus<br>
            <strong>PRIMA INSANI</strong>
            <br><br><br><br><br>
            <span class="ttd-nama">{{ $tahunAjaranAktif->kepala_sekolah ?? '-' }}</span><br>
            <span class="ttd-nuptk">
                @if(!empty($tahunAjaranAktif->nuptk))
                    NUPTK. {{ $tahunAjaranAktif->nuptk }}
                @else
                    NIPY. {{ $tahunAjaranAktif->nipy ?? '-' }}
                @endif
            </span>
        </td>
    </tr>
</table>

<div class="page-break"></div>

{{-- ===================== KRITERIA PENILAIAN ===================== --}}
<div class="title" style="margin-bottom: 35px;">
    <h3>KRITERIA PENILAIAN PENCAPAIAN PERKEMBANGAN SISWA</h3>
</div>

<div style="width: 84%; margin: 0 auto;">
    <table style="width: 100%; border-collapse: collapse; font-family: 'Times New Roman', Times, serif; font-size: 11.5pt; line-height: 1.45; color: #000;">
        @forelse ($kriterias as $kriteria)
            <tr>
                <td style="width: 22px; vertical-align: top; padding: 0 0 12px 0; font-weight: bold;">
                    {{ $loop->iteration }}.
                </td>
                <td style="width: 55px; vertical-align: top; padding: 0 0 12px 0; text-align: center; font-weight: bold;">
                    {{ $kriteria->kriteria }}
                </td>
                <td style="width: 14px; vertical-align: top; padding: 0 0 12px 0;">:</td>
                <td style="vertical-align: top; padding: 0 0 12px 8px; text-align: justify;">
                    {{ $kriteria->deskripsi }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" style="text-align: center; padding-top: 10px;">
                    Data kriteria penilaian belum ada.
                </td>
            </tr>
        @endforelse
    </table>
</div>

<div class="page-break"></div>

{{-- ===================== NARASI PERKEMBANGAN ===================== --}}
<div class="title" style="margin-bottom: 15px;">
    <h3>LAPORAN PENCAPAIAN PERKEMBANGAN SISWA</h3>
</div>

<table class="table-meta">
    <tr>
        <td style="width: 16%;"><strong>Nama Siswa</strong></td>
        <td style="width: 2%;">:</td>
        <td style="width: 39%; padding-right: 12px;">{{ $anggotaKelas->siswa->nama_siswa ?? '-' }}</td>
        <td style="width: 19%;"><strong>Kelompok Usia</strong></td>
        <td style="width: 2%;">:</td>
        <td style="width: 22%;">{{ $usia }} Tahun</td>
    </tr>
    <tr>
        <td><strong>NIS</strong></td>
        <td>:</td>
        <td style="padding-right: 12px;">{{ $anggotaKelas->siswa->nis ?? '-' }}</td>
        <td><strong>Tahun Ajaran</strong></td>
        <td>:</td>
        <td>{{ $tahunAjaranAktif->tahun_ajaran ?? '2023/2024' }}</td>
    </tr>
    <tr>
        <td><strong>NISN</strong></td>
        <td>:</td>
        <td style="padding-right: 12px;">{{ $anggotaKelas->siswa->nisn ?? '-' }}</td>
        <td><strong>Semester</strong></td>
        <td>:</td>
        <td>{{ $tahunAjaranAktif->semester ?? 'ganjil' }}</td>
    </tr>
</table>

@foreach($narasiCapaian as $judulElemen => $isiNarasi)
    <div style="margin-top: 15px; margin-bottom: 15px;">
        <div style="font-weight: bold; font-size: 12pt; margin-bottom: 6px; page-break-after: avoid;">
            {{ $judulElemen }}
        </div>
        <div style="font-size: 11pt;">
            {!! $isiNarasi !!}
        </div>
    </div>
@endforeach

{{-- ===================== NARASI CATATAN 20 SIKAP MULIA ===================== --}}
<div style="margin-top: 15px; margin-bottom: 18px;">
    <div style="font-weight: bold; font-size: 12pt; margin-bottom: 6px; page-break-after: avoid;">
        Catatan 20 Sikap Mulia
    </div>
    <div style="font-size: 11pt;">
        {!! $narasiSikapMulia !!}
    </div>
</div>

<div class="invoice-box">
    <table style="width: 100%; border-collapse: collapse; border: 1px solid black;">
        <tr>
            <td style="border: 1px solid black; padding: 8px; vertical-align: top;">
                <div style="text-align: center; font-weight: bold; margin-bottom: 8px;">Refleksi Orang Tua</div>
                <div style="border-bottom: 1px solid #aaa; margin-bottom: 12px; height: 12px;"></div>
                <div style="border-bottom: 1px solid #aaa; margin-bottom: 12px; height: 12px;"></div>
                <div style="border-bottom: 1px solid #aaa; margin-bottom: 12px; height: 12px;"></div>
                <div style="border-bottom: 1px solid #aaa; margin-bottom: 12px; height: 12px;"></div>
                <div style="border-bottom: 1px solid #aaa; margin-bottom: 5px; height: 12px;"></div>
            </td>
            <td style="border: 1px solid black; padding: 8px; text-align: center; vertical-align: top;">
                <div style="font-weight: bold; margin-bottom: 90px;">Tanda tangan Orang Tua</div>
                <div>...................................................</div>
            </td>
        </tr>
    </table>
</div>

<table style="width: 100%; margin-top: 25px; border-collapse: collapse;">
    <tr>
        <td style="width: 55%;"></td>
        <td style="width: 45%; text-align: center; vertical-align: top;">
            Garut, {{ $tglTtd }}
            <div>Mengetahui,</div>
            <div>Kepala Taman Kanak-Kanak Islam Plus</div>
            <div style="font-weight: bold; margin-bottom: 60px;">PRIMA INSANI</div>
            <div style="font-weight: bold; text-decoration: underline;">
                {{ $tahunAjaranAktif->kepala_sekolah ?? '-' }}
            </div>
            <div>
                @if(!empty($tahunAjaranAktif->nuptk))
                    NUPTK. {{ $tahunAjaranAktif->nuptk }}
                @else
                    NIPY. {{ $tahunAjaranAktif->nipy ?? '-' }}
                @endif
            </div>
        </td>
    </tr>
</table>

<div class="page-break"></div>

{{-- ===================== TABEL CAPAIAN PERKEMBANGAN ===================== --}}
<div class="title" style="margin-bottom: 15px;">
    <h3>LAPORAN PENCAPAIAN PERKEMBANGAN SISWA</h3>
</div>

<table class="table-meta">
    <tr>
        <td style="width: 16%;"><strong>Nama Siswa</strong></td>
        <td style="width: 2%;">:</td>
        <td style="width: 39%; padding-right: 12px;">{{ $anggotaKelas->siswa->nama_siswa ?? '-' }}</td>
        <td style="width: 19%;"><strong>Kelompok Usia</strong></td>
        <td style="width: 2%;">:</td>
        <td style="width: 22%;">{{ $usia }} Tahun</td>
    </tr>
    <tr>
        <td><strong>NIS</strong></td>
        <td>:</td>
        <td style="padding-right: 12px;">{{ $anggotaKelas->siswa->nis ?? '-' }}</td>
        <td><strong>Tahun Ajaran</strong></td>
        <td>:</td>
        <td>{{ $tahunAjaranAktif->tahun_ajaran ?? '2023/2024' }}</td>
    </tr>
    <tr>
        <td><strong>NISN</strong></td>
        <td>:</td>
        <td style="padding-right: 12px;">{{ $anggotaKelas->siswa->nisn ?? '-' }}</td>
        <td><strong>Semester</strong></td>
        <td>:</td>
        <td>{{ $tahunAjaranAktif->semester ?? 'ganjil' }}</td>
    </tr>
</table>

@php $printedCapaianTable = 0; @endphp
@foreach($daftarCapaian as $capaian)
    {{-- Sembunyikan bagian SKL agar tidak ikut tercetak di PDF --}}
    @if(stripos($capaian['judul_utama'] ?? '', 'skl') !== false)
        @continue
    @endif

    @if(!empty($capaian['is_split']))
        @forelse($capaian['sub_grup'] as $namaSub => $indikators)
            @php
                $isFirstTable = $printedCapaianTable === 0;
                $printedCapaianTable++;
                $shouldKeep = !$isFirstTable || count($indikators) <= 10;
            @endphp
            <div @class(['keep-together' => $shouldKeep])>
                @if($loop->first)
                    <div class="kategori-title">{{ $capaian['judul_utama'] }}</div>
                @endif
                <div class="subkategori-title">{{ $loop->iteration }}.&nbsp;&nbsp;{{ $namaSub }}</div>

                <table class="table-rapot">
                    <colgroup>
                        <col style="width: 6%;">
                        <col style="width: 68%;">
                        <col style="width: 6.5%;">
                        <col style="width: 6.5%;">
                        <col style="width: 6.5%;">
                        <col style="width: 6.5%;">
                    </colgroup>
                    <thead>
                        <tr>
                            <th style="width: 6%;">NO.</th>
                            <th style="width: 68%;">INDIKATOR</th>
                            <th colspan="4" style="width: 26%; padding: 0;">
                                <table class="thead-sub">
                                    <tr>
                                        <th colspan="4" class="thead-sub-top">CAPAIAN<br>PERKEMBANGAN</th>
                                    </tr>
                                    <tr>
                                        <th style="width: 25%;">BB</th>
                                        <th style="width: 25%;">MB</th>
                                        <th style="width: 25%;">BSH</th>
                                        <th style="width: 25%;" class="last-col">BSB</th>
                                    </tr>
                                </table>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($indikators as $indikator)
                            @php
                                $item = $anggotaKelas?->hasilCapaian?->first(function($h) use ($indikator) {
                                    return $h->indikator_id == $indikator->id;
                                });
                                $nilai = $item ? strtoupper(trim($item->nilai)) : null;
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}.</td>
                                <td class="col-justify">{{ $indikator->nama_indikator }}</td>
                                @foreach($opsiNilai as $opsi)
                                    <td>@if($nilai == $opsi){!! $centang !!}@endif</td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty-row">Belum ada indikator</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @empty
            <div class="kategori-title">{{ $capaian['judul_utama'] }}</div>
        @endforelse
    @else
        @php
            $isFirstTable = $printedCapaianTable === 0;
            $printedCapaianTable++;
            $shouldKeep = !$isFirstTable || count($capaian['indikators']) <= 10;
        @endphp
        <div @class(['keep-together' => $shouldKeep])>
            <div class="kategori-title">{{ $capaian['judul_utama'] }}</div>

            <table class="table-rapot">
                <colgroup>
                    <col style="width: 6%;">
                    <col style="width: 68%;">
                    <col style="width: 6.5%;">
                    <col style="width: 6.5%;">
                    <col style="width: 6.5%;">
                    <col style="width: 6.5%;">
                </colgroup>
                <thead>
                    <tr>
                        <th style="width: 6%;">NO.</th>
                        <th style="width: 68%;">INDIKATOR</th>
                        <th colspan="4" style="width: 26%; padding: 0;">
                            <table class="thead-sub">
                                <tr>
                                    <th colspan="4" class="thead-sub-top">CAPAIAN<br>PERKEMBANGAN</th>
                                </tr>
                                <tr>
                                    <th style="width: 25%;">BB</th>
                                    <th style="width: 25%;">MB</th>
                                    <th style="width: 25%;">BSH</th>
                                    <th style="width: 25%;" class="last-col">BSB</th>
                                </tr>
                            </table>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($capaian['indikators'] as $indikator)
                        @php
                            $item = $anggotaKelas?->hasilCapaian?->first(function($h) use ($indikator) {
                                return $h->indikator_id == $indikator->id;
                            });
                            $nilai = $item ? strtoupper(trim($item->nilai)) : null;
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}.</td>
                            <td class="col-justify">{{ $indikator->nama_indikator }}</td>
                            @foreach($opsiNilai as $opsi)
                                <td>@if($nilai == $opsi){!! $centang !!}@endif</td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-row">Belum ada indikator</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
@endforeach

<div class="page-break"></div>

{{-- ===================== LAPORAN PERKEMBANGAN HAFALAN ===================== --}}
<div class="title" style="margin-bottom: 15px;">
    <h3>LAPORAN PERKEMBANGAN HAFALAN</h3>
</div>

<table class="table-meta">
    <tr>
        <td style="width: 16%;"><strong>Nama Siswa</strong></td>
        <td style="width: 2%;">:</td>
        <td style="width: 39%; padding-right: 12px;">{{ $anggotaKelas->siswa->nama_siswa ?? '-' }}</td>
        <td style="width: 19%;"><strong>Kelompok Usia</strong></td>
        <td style="width: 2%;">:</td>
        <td style="width: 22%;">{{ $usia }} Tahun</td>
    </tr>
    <tr>
        <td><strong>NIS</strong></td>
        <td>:</td>
        <td style="padding-right: 12px;">{{ $anggotaKelas->siswa->nis ?? '-' }}</td>
        <td><strong>Tahun Ajaran</strong></td>
        <td>:</td>
        <td>{{ $tahunAjaranAktif->tahun_ajaran ?? '2023/2024' }}</td>
    </tr>
    <tr>
        <td><strong>NISN</strong></td>
        <td>:</td>
        <td style="padding-right: 12px;">{{ $anggotaKelas->siswa->nisn ?? '-' }}</td>
        <td><strong>Semester</strong></td>
        <td>:</td>
        <td>{{ $tahunAjaranAktif->semester ?? 'ganjil' }}</td>
    </tr>
</table>

<table class="table-rapot">
    <colgroup>
        <col style="width: 6%;">
        <col style="width: 68%;">
        <col style="width: 6.5%;">
        <col style="width: 6.5%;">
        <col style="width: 6.5%;">
        <col style="width: 6.5%;">
    </colgroup>
    <thead>
        <tr>
            <th style="width: 6%;">NO.</th>
            <th style="width: 68%;">MATERI</th>
            <th colspan="4" style="width: 26%; padding: 0;">
                <table class="thead-sub">
                    <tr>
                        <th colspan="4" class="thead-sub-top">CAPAIAN<br>PERKEMBANGAN</th>
                    </tr>
                    <tr>
                        <th style="width: 25%;">BB</th>
                        <th style="width: 25%;">MB</th>
                        <th style="width: 25%;">BSH</th>
                        <th style="width: 25%;" class="last-col">BSB</th>
                    </tr>
                </table>
            </th>
        </tr>
    </thead>
    <tbody>
        @php
            $arabic = app(\App\Services\ArabicGlyphService::class);
            $opsiNilai = ['BB', 'MB', 'BSH', 'BSB'];
        @endphp
        @foreach($daftarHafalan as $judulHafalan => $materis)
            @php
                $namaJudulClean = trim(preg_replace('/^[A-Z]\.\s*/i', '', $judulHafalan));
                $namaJudulLower = str_replace([' ', '_'], '-', mb_strtolower($namaJudulClean));
                $isTahsin = stripos($judulHafalan, 'tahsin') !== false;
                $isHadits = stripos($judulHafalan, 'hadits') !== false;

                $kategoriSingleRow = [
                    'nama-nama-nabi',
                    'nama-nama-malaikat',
                    'rukun-iman',
                    'praktik-wudhu',
                    'praktik-shalat',
                ];
                $isSingleRow = in_array($namaJudulLower, $kategoriSingleRow);
            @endphp

            @if($isSingleRow)
                @php
                    $materiItem = $materis->first();
                    $itemHafalan = $materiItem ? $anggotaKelas?->nilaiHafalan?->first(function($nh) use ($materiItem) {
                        return $nh->materi_id == $materiItem->id;
                    }) : null;
                    $nilaiHafalan = $itemHafalan ? strtoupper(trim($itemHafalan->nilai)) : null;
                @endphp
                <tr>
                    <td style="font-weight: bold;">{{ $loop->iteration }}.</td>
                    <td class="col-left" style="font-weight: bold;">{{ $namaJudulClean }}</td>
                    @foreach($opsiNilai as $opsi)
                        <td>@if($nilaiHafalan == $opsi){!! $centang !!}@endif</td>
                    @endforeach
                </tr>
            @else
                <tr style="page-break-after: avoid; break-after: avoid;">
                    <td style="font-weight: bold; vertical-align: top;">{{ $loop->iteration }}.</td>
                    <td class="col-left" style="font-weight: bold;" colspan="5">{{ $namaJudulClean }}</td>
                </tr>

                @forelse($materis as $subIndex => $materi)
                    @php
                        $itemHafalan = $anggotaKelas?->nilaiHafalan?->first(function($nh) use ($materi) {
                            return $nh->materi_id == $materi->id;
                        });

                        if (!$itemHafalan && $isTahsin) {
                            $itemHafalan = $anggotaKelas?->nilaiHafalan?->first(function($nh) {
                                return !empty($nh->jilid) || !empty($nh->halaman);
                            });
                        }

                        $nilaiHafalan = $itemHafalan ? strtoupper(trim($itemHafalan->nilai)) : null;
                    @endphp
                    <tr>
                        <td></td>
                        <td class="col-left" style="padding-left: 12px;">
                            @if($isTahsin)
                                <div>{!! e($materi->nama_materi ?? '-') !!} {{ $itemHafalan->jilid ?? '' }} Halaman {{ $itemHafalan->halaman ?? '' }}</div>
                            @else
                                <table class="table-nested">
                                    <tr>
                                        <td style="width: 20px;">{{ $subIndex + 1 }}.</td>
                                        <td>
                                            @if($isHadits)
                                                @php $lines = explode("\n", str_replace(["\r\n", "\r"], "\n", trim($materi->nama_materi ?? ''))); @endphp
                                                @foreach($lines as $lineIndex => $line)
                                                    @if($lineIndex == 1)
                                                        <div class="arabic-hadits">
                                                            {!! nl2br(e($arabic->utf8Glyphs(trim($line), 50)), false) !!}
                                                        </div>
                                                    @else
                                                        <div>{!! $arabic->formatInlineArabic(trim($line), 50) !!}</div>
                                                    @endif
                                                @endforeach
                                            @else
                                                {!! $arabic->formatInlineArabic($materi->nama_materi ?? '-', 50) !!}
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            @endif
                        </td>
                        @foreach($opsiNilai as $opsi)
                            <td>@if($nilaiHafalan == $opsi){!! $centang !!}@endif</td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td></td>
                        <td colspan="5" class="col-left" style="padding-left: 12px; color: #777;">- Belum ada materi -</td>
                    </tr>
                @endforelse
            @endif
        @endforeach
    </tbody>
</table>

<div class="page-break"></div>

{{-- ===================== LAPORAN KESEHATAN ===================== --}}
<div class="content">
    <h3 style="text-align: center; line-height: 1.6; font-weight: bold; font-size: 18px;">
        LAPORAN KESEHATAN
    </h3>
</div>

<div class="keep-together">
    <p style="font-weight: bold; margin-top: 14px; margin-bottom: 5px; text-align: left;">I. KEBERSIHAN PRIBADI</p>
    <table class="table-rapot table-compact">
    <thead>
        <tr>
            <th style="width: 6%;">NO.</th>
            <th style="width: 38%;">KEADAAN</th>
            <th style="width: 16%;">BERSIH</th>
            <th style="width: 16%;">KOTOR</th>
            <th style="width: 24%;">KETERANGAN</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td class="col-left">Pakaian</td>
            <td>@if(strtolower($anggotaKelas?->kebersihanSiswa?->hasil_pakaian) == 'bersih'){!! $centang !!}@endif</td>
            <td>@if(strtolower($anggotaKelas?->kebersihanSiswa?->hasil_pakaian) == 'kotor'){!! $centang !!}@endif</td>
            <td>{{ $anggotaKelas?->kesehatanSiswa?->keterangan }}</td>
        </tr>
        <tr>
            <td>2</td>
            <td class="col-left">Kuku</td>
            <td>@if(strtolower($anggotaKelas?->kebersihanSiswa?->hasil_kuku) == 'bersih'){!! $centang !!}@endif</td>
            <td>@if(strtolower($anggotaKelas?->kebersihanSiswa?->hasil_kuku) == 'kotor'){!! $centang !!}@endif</td>
            <td></td>
        </tr>
        <tr>
            <td>3</td>
            <td class="col-left">Rambut</td>
            <td>@if(strtolower($anggotaKelas?->kebersihanSiswa?->hasil_rambut) == 'bersih'){!! $centang !!}@endif</td>
            <td>@if(strtolower($anggotaKelas?->kebersihanSiswa?->hasil_rambut) == 'kotor'){!! $centang !!}@endif</td>
            <td></td>
        </tr>
        <tr>
            <td>4</td>
            <td class="col-left">Kulit</td>
            <td>@if(strtolower($anggotaKelas?->kebersihanSiswa?->hasil_kulit) == 'bersih'){!! $centang !!}@endif</td>
            <td>@if(strtolower($anggotaKelas?->kebersihanSiswa?->hasil_kulit) == 'kotor'){!! $centang !!}@endif</td>
            <td></td>
        </tr>
    </tbody>
    </table>
</div>

<div class="keep-together">
    <p style="font-weight: bold; margin-top: 16px; margin-bottom: 5px; text-align: left;">II. KONDISI TUBUH</p>
    <table class="table-rapot table-compact">
    <thead>
        <tr>
            <th style="width: 6%;">NO.</th>
            <th style="width: 44%;">KONDISI</th>
            <th style="width: 50%;">KETERANGAN</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td class="col-left">Mata</td>
            <td>{{ $anggotaKelas?->kesehatanMata?->kesehatan_mata ?? '-' }}</td>
        </tr>
        <tr>
            <td>2</td>
            <td class="col-left">Telinga</td>
            <td>{{ $anggotaKelas?->kesehatanTelinga?->kesehatan_telinga ?? '-' }}</td>
        </tr>
        <tr>
            <td>3</td>
            <td class="col-left">Gigi</td>
            <td>{{ $anggotaKelas?->kesehatanGigi?->kesehatan_gigi ?? '-' }}</td>
        </tr>
        <tr>
            <td>4</td>
            <td class="col-left">Mulut</td>
            <td>{{ $anggotaKelas?->kesehatanMulut?->kesehatan_mulut ?? '-' }}</td>
        </tr>
        <tr>
            <td>5</td>
            <td class="col-left">Berat Badan</td>
            <td>{{ $anggotaKelas?->kondisiTubuh?->berat_badan ?? '-' }} Kg</td>
        </tr>
        <tr>
            <td>6</td>
            <td class="col-left">Tinggi Badan</td>
            <td>{{ $anggotaKelas?->kondisiTubuh?->tinggi_badan ?? '-' }} Cm</td>
        </tr>
        <tr>
            <td>7</td>
            <td class="col-left">LILA</td>
            <td>{{ $anggotaKelas?->kondisiTubuh?->lila ?? '-' }} Cm</td>
        </tr>
        <tr>
            <td>8</td>
            <td class="col-left">LIKA</td>
            <td>{{ $anggotaKelas?->kondisiTubuh?->lika ?? '-' }} Cm</td>
        </tr>
    </tbody>
</table>
</div>

<div class="page-break"></div>

{{-- ===================== LAPORAN KEHADIRAN ===================== --}}
<div class="content">
    <h3 style="line-height: 1.6">
        <strong>LAPORAN KEHADIRAN</strong>
    </h3>

    <div class="invoice-box">
        <table style="width: 100%; border-collapse: collapse; table-layout: fixed; border: 1px solid black;">
            <thead>
                <tr>
                    <th style="width: 6%; text-align: center; border: 1px solid black; padding: 6px 4px;">NO.</th>
                    <th style="width: 94%; text-align: center; border: 1px solid black; padding: 6px;" colspan="2">KETIDAKHADIRAN</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="text-align: center; border: 1px solid black; padding: 6px 4px;">1</td>
                    <td style="width: 54%; border: 1px solid black; padding: 6px 8px;">Sakit</td>
                    <td style="width: 40%; text-align: center; border: 1px solid black; padding: 6px;">
                        {{ $anggotaKelas->kehadiran?->sakit ? $anggotaKelas->kehadiran->sakit . ' hari' : '—' }}
                    </td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black; padding: 6px 4px;">2</td>
                    <td style="border: 1px solid black; padding: 6px 8px;">Izin</td>
                    <td style="text-align: center; border: 1px solid black; padding: 6px;">
                        {{ $anggotaKelas->kehadiran?->izin ? $anggotaKelas->kehadiran->izin . ' hari' : '—' }}
                    </td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black; padding: 6px 4px;">3</td>
                    <td style="border: 1px solid black; padding: 6px 8px;">Tanpa Keterangan</td>
                    <td style="text-align: center; border: 1px solid black; padding: 6px;">
                        {{ $anggotaKelas->kehadiran?->tanpa_keterangan ? $anggotaKelas->kehadiran->tanpa_keterangan . ' hari' : '—' }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <br>

    <div class="invoice-box">
        <table style="width: 100%; border-collapse: collapse; border: 1px solid black;">
            <tr>
                <td style="width: 60%; border: 1px solid black; padding: 8px; vertical-align: top;">
                    <div style="text-align: center; font-weight: bold; margin-bottom: 8px;">Komentar Guru</div>
                    <div style="text-align: justify; line-height: 1.4; font-size: 11pt;">
                        {{ $anggotaKelas->catatan->catatan ?? '-' }}
                    </div>
                </td>
                <td style="width: 40%; border: 1px solid black; padding: 8px; text-align: center; vertical-align: middle;">
                    <div style="font-weight: bold; margin-bottom: 70px;">Tanda tangan Guru</div>
                    <div style="display: inline-block; text-align: center;">
                        <div style="font-weight: bold; border-bottom: 1px solid black; padding-bottom: 1px; display: inline-block;">
                            {{ $anggotaKelas->kelas->waliKelas->nama_guru ?? '-' }}
                        </div>
                        <div style="margin-top: 2px;">
                            @if(!empty($anggotaKelas->kelas->waliKelas->nuptk))
                                NUPTK. {{ $anggotaKelas->kelas->waliKelas->nuptk }}
                            @else
                                NIPY. {{ $anggotaKelas->kelas->waliKelas->nip ?? '-' }}
                            @endif
                        </div>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="border: 1px solid black; padding: 8px; vertical-align: top;">
                    <div style="text-align: center; font-weight: bold; margin-bottom: 8px;">Komentar Orang Tua</div>
                    <div style="border-bottom: 1px solid #aaa; margin-bottom: 12px; height: 12px;"></div>
                    <div style="border-bottom: 1px solid #aaa; margin-bottom: 12px; height: 12px;"></div>
                    <div style="border-bottom: 1px solid #aaa; margin-bottom: 12px; height: 12px;"></div>
                    <div style="border-bottom: 1px solid #aaa; margin-bottom: 12px; height: 12px;"></div>
                    <div style="border-bottom: 1px solid #aaa; margin-bottom: 5px; height: 12px;"></div>
                </td>
                <td style="border: 1px solid black; padding: 8px; text-align: center; vertical-align: top;">
                    <div style="font-weight: bold; margin-bottom: 90px;">Tanda tangan Orang Tua</div>
                    <div>...................................................</div>
                </td>
            </tr>
        </table>
    </div>

    <table style="width: 100%; margin-top: 25px; border-collapse: collapse;">
        <tr>
            <td style="width: 55%;"></td>
            <td style="width: 45%; text-align: center; vertical-align: top;">
                Garut, {{ $tglTtd }}
                <div>Mengetahui,</div>
                <div>Kepala Taman Kanak-Kanak Islam Plus</div>
                <div style="font-weight: bold; margin-bottom: 60px;">PRIMA INSANI</div>
                <div style="font-weight: bold; text-decoration: underline;">
                    {{ $tahunAjaranAktif->kepala_sekolah ?? '-' }}
                </div>
                <div>
                    @if(!empty($tahunAjaranAktif->nuptk))
                        NUPTK. {{ $tahunAjaranAktif->nuptk }}
                    @else
                        NIPY. {{ $tahunAjaranAktif->nipy ?? '-' }}
                    @endif
                </div>
            </td>
        </tr>
    </table>
</div>

</body>
</html>
