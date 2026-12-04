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

    .judul-kategori {
        page-break-after: avoid;
        break-after: avoid;
        margin-bottom: 4px;
        font-weight: bold;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        page-break-inside: auto;
    }

    thead {
        display: table-header-group;
    }

    tr {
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
        margin-bottom: 10px;
    }

    .table-rapot th,
    .table-rapot td {
        border: 1px solid #000;
        padding: 5px 4px;
        vertical-align: middle;
    }

    .table-rapot td.col-justify {
        text-align: justify;
        padding: 5px 8px;
        line-height: 1.35;
    }

    .table-rapot td.col-left {
        text-align: left;
        padding: 5px 8px;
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
<div style="position: absolute; width: 100%; height: 100%; top: 0; left: 0; right: 0; bottom: 0; margin: 0; padding: 0; font-family: 'Times New Roman', Times, serif; text-align: center;">

    <img src="{{ public_path('asset/cover_tk.png') }}" alt="Logo Sekolah" style="position: absolute; width: 100%; height: 100%; top: 0; left: 0; z-index: -1; object-fit: cover;">

    <div style="position: absolute; top: 12%; left: 10%; right: 10%; text-align: center; z-index: 1;">
        <h3 style="line-height: 1.3; font-size: 15px; font-weight: bold; margin: 0; letter-spacing: 0.5px; text-transform: uppercase; color: #000;">
            LAPORAN PERKEMBANGAN ANAK DIDIK<br>
            USIA {{ $usia ?? '5-6' }} TAHUN<br>
            TAHUN AJARAN {{ str_replace('/', '-', $tahunAjaranAktif->tahun_ajaran ?? '2026-2027') }}
        </h3>
    </div>

    <div style="position: absolute; top: 62%; left: 15%; right: 15%; text-align: center; z-index: 1;">
    <div style="font-size: 11px; font-weight: bold; color: #000; margin-bottom: 2px; font-family: Tahoma, sans-serif;">
        Nama Anak Didik
    </div>
    <div style="font-size: 14px; font-weight: bold; color: #000; margin-bottom: 10px;">
        {{ $anggotaKelas->siswa->nama_siswa ?? '-' }}
    </div>
    
    <div style="font-size: 11px; font-weight: bold; color: #000; margin-bottom: 2px; font-family: Tahoma, sans-serif;">
        Nomor Induk / NIS
    </div>
    <div style="font-size: 13px; font-weight: bold; color: #000;">
        {{ $anggotaKelas->siswa->nis ?? '-' }}
    </div>
</div>

</div>

<div class="page-break"></div>

<div style="font-family: 'Times New Roman', Times, serif; text-align: center; padding: 10px 0;">
    <div style="width: 100%; margin: 0 auto;">
        <h3 style="line-height: 1.5; font-size: 20px; font-weight: bold; margin: 0; letter-spacing: 0.5px; text-transform: uppercase;">
            LAPORAN PERKEMBANGAN SISWA<br>
            USIA {{ $usia }} TAHUN <br>
            TAHUN AJARAN {{ str_replace('/', '-', $tahunAjaranAktif->tahun_ajaran ?? '2025-2026') }}
        </h3>
    </div>

    <div style="margin: 60px 0 80px 0;">
        <img src="{{ public_path('asset/bw_logo_tk.png') }}" alt="Logo Sekolah" style="width: 280px; height: auto;">
    </div>

    <table class="table-cover" style="width: 270px !important; margin: 0 auto !important; border-collapse: collapse; font-size: 13px; line-height: 1.6; text-align: left; padding-left: 25px;">
        <tr>
            <td style="width: 115px; padding-bottom: 3px; vertical-align: top;">Nama PAUD</td>
            <td style="width: 10px; padding-bottom: 3px; vertical-align: top;">:</td>
            <td style="padding-bottom: 3px; vertical-align: top;">{{ $sekolah->nama_sekolah ?? '-' }}</td>
        </tr>
        <tr>
            <td style="padding-bottom: 3px; vertical-align: top;">NPSN</td>
            <td style="padding-bottom: 3px; vertical-align: top;">:</td>
            <td style="padding-bottom: 3px; vertical-align: top;">{{ $sekolah->npsn ?? '-' }}</td>
        </tr>
        <tr>
            <td style="vertical-align: top; padding-bottom: 3px;">Alamat</td>
            <td style="vertical-align: top; padding-bottom: 3px;">:</td>
            <td style="padding-bottom: 3px; vertical-align: top;">
                {{ $sekolah->alamat ?? '-' }}<br>
                Kode Pos {{ $sekolah->kode_pos ?? '44112' }}<br>
                Telp. {{ $sekolah->telepon ?? '-' }}
            </td>
        </tr>
        <tr>
            <td style="padding-bottom: 3px; vertical-align: top;">Desa / Kelurahan</td>
            <td style="padding-bottom: 3px; vertical-align: top;">:</td>
            <td style="padding-bottom: 3px; vertical-align: top;">{{ $sekolah->desa ?? '-' }}</td>
        </tr>
        <tr>
            <td style="padding-bottom: 3px; vertical-align: top;">Kecamatan</td>
            <td style="padding-bottom: 3px; vertical-align: top;">:</td>
            <td style="padding-bottom: 3px; vertical-align: top;">{{ $sekolah->kecamatan ?? '-' }}</td>
        </tr>
        <tr>
            <td style="padding-bottom: 3px; vertical-align: top;">Kabupaten</td>
            <td style="padding-bottom: 3px; vertical-align: top;">:</td>
            <td style="padding-bottom: 3px; vertical-align: top;">{{ $sekolah->kabupaten ?? '-' }}</td>
        </tr>
        <tr>
            <td style="padding-bottom: 3px; vertical-align: top;">Provinsi</td>
            <td style="padding-bottom: 3px; vertical-align: top;">:</td>
            <td style="padding-bottom: 3px; vertical-align: top;">{{ $sekolah->provinsi ?? '-' }}</td>
        </tr>
    </table>
</div>

<div class="page-break"></div>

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
            Garut, {{ $tglTtd }}<br>
            <div>Mengetahui,</div>
            Kepala Taman Kanak–kanak Islam Plus<br>
            <strong>PRIMA INSANI</strong>
            <br><br><br><br><br>
            <span class="ttd-nama">{{ $tahunAjaranAktif->kepala_sekolah ?? '-' }}</span><br>
            <span class="ttd-nuptk">NUPTK.{{ $tahunAjaranAktif->nuptk ?? '-' }}</span>
        </td>
    </tr>
</table>

<div class="page-break"></div>

<div style="text-align: center; margin-bottom: 40px;">
    <h3 style="font-size: 14px; font-weight: bold; margin: 0; letter-spacing: 0.3px; color: #000;">
        KRITERIA PENILAIAN PENCAPAIAN PERKEMBANGAN SISWA
    </h3>
</div>

<div style="width: 75%; margin: 0 auto;">
    <table style="width: 100%; border-collapse: collapse; font-size: 13px; line-height: 1.5; color: #000;">
        @forelse ($kriterias as $kriteria)
            <tr>
                <td style="width: 10px; vertical-align: top; padding: 0 0 10px 0; font-weight: bold;">
                    {{ $loop->iteration }}.
                </td>
                <td style="width: 55px; vertical-align: top; padding: 0 0 10px 0; text-align: center; font-weight: bold;">
                    {{ $kriteria->kriteria }}
                </td>
                <td style="width: 15px; vertical-align: top; padding: 0 0 10px 0;">:</td>
                <td style="vertical-align: top; padding: 0 0 10px 10px; text-align: justify;">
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

<div class="title" style="margin-bottom: 15px;">
    <h3>LAPORAN PENCAPAIAN PERKEMBANGAN SISWA</h3>
</div>

<table class="table-biodata" style="margin-bottom: 15px; margin-left: 50px; width: 90%; table-layout: fixed; border-collapse: collapse;">
    <tr>
        <td style="width: 15%; vertical-align: top; white-space: nowrap;"><strong>Nama Siswa</strong></td>
        <td style="width: 2%; vertical-align: top;">:</td>
        <td style="width: 41%; vertical-align: top; padding-right: 15px; white-space: normal !important; word-wrap: break-word; overflow-wrap: break-word;">
            {{ $anggotaKelas->siswa->nama_siswa ?? '-' }}
        </td>
        <td style="width: 18%; vertical-align: top; white-space: nowrap;"><strong>Kelompok Usia</strong></td>
        <td style="width: 2%; vertical-align: top;">:</td>
        <td style="width: 22%; vertical-align: top;">{{ $usia }} Tahun</td>
    </tr>
    <tr>
        <td style="vertical-align: top;"><strong>NIS</strong></td>
        <td style="vertical-align: top;">:</td>
        <td style="vertical-align: top; padding-right: 15px;">{{ $anggotaKelas->siswa->nis ?? '-' }}</td>
        <td style="vertical-align: top;"><strong>Tahun Ajaran</strong></td>
        <td style="vertical-align: top;">:</td>
        <td style="vertical-align: top;">{{ $tahunAjaranAktif->tahun_ajaran ?? '2023/2024' }}</td>
    </tr>
    <tr>
        <td style="vertical-align: top;"><strong>NISN</strong></td>
        <td style="vertical-align: top;">:</td>
        <td style="vertical-align: top; padding-right: 15px;">{{ $anggotaKelas->siswa->nisn ?? '-' }}</td>
        <td style="vertical-align: top;"><strong>Semester</strong></td>
        <td style="vertical-align: top;">:</td>
        <td style="vertical-align: top;">{{ $tahunAjaranAktif->semester ?? 'ganjil' }}</td>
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
            <div>NUPTK. {{ $tahunAjaranAktif->nuptk ?? '-' }}</div>
        </td>
    </tr>
</table>

<div class="page-break"></div>

<div class="title" style="margin-bottom: 15px;">
    <h3>LAPORAN PENCAPAIAN PERKEMBANGAN SISWA</h3>
</div>

<table class="table-biodata" style="margin-bottom: 15px; margin-left: 50px; width: 90%; table-layout: fixed; border-collapse: collapse;">
    <tr>
        <td style="width: 15%; vertical-align: top; white-space: nowrap;"><strong>Nama Siswa</strong></td>
        <td style="width: 2%; vertical-align: top;">:</td>
        <td style="width: 41%; vertical-align: top; padding-right: 15px; white-space: normal !important; word-wrap: break-word; overflow-wrap: break-word;">
            {{ $anggotaKelas->siswa->nama_siswa ?? '-' }}
        </td>
        <td style="width: 18%; vertical-align: top; white-space: nowrap;"><strong>Kelompok Usia</strong></td>
        <td style="width: 2%; vertical-align: top;">:</td>
        <td style="width: 22%; vertical-align: top;">{{ $usia }} Tahun</td>
    </tr>
    <tr>
        <td style="vertical-align: top;"><strong>NIS</strong></td>
        <td style="vertical-align: top;">:</td>
        <td style="vertical-align: top; padding-right: 15px;">{{ $anggotaKelas->siswa->nis ?? '-' }}</td>
        <td style="vertical-align: top;"><strong>Tahun Ajaran</strong></td>
        <td style="vertical-align: top;">:</td>
        <td style="vertical-align: top;">{{ $tahunAjaranAktif->tahun_ajaran ?? '2023/2024' }}</td>
    </tr>
    <tr>
        <td style="vertical-align: top;"><strong>NISN</strong></td>
        <td style="vertical-align: top;">:</td>
        <td style="vertical-align: top; padding-right: 15px;">{{ $anggotaKelas->siswa->nisn ?? '-' }}</td>
        <td style="vertical-align: top;"><strong>Semester</strong></td>
        <td style="vertical-align: top;">:</td>
        <td style="vertical-align: top;">{{ $tahunAjaranAktif->semester ?? 'ganjil' }}</td>
    </tr>
</table>

<br>
@foreach($daftarCapaian as $capaian)
    <div class="kategori-title" style="font-weight: bold; margin-top: 12px; margin-bottom: 5px; page-break-after: avoid;">
        {{ $capaian['judul_utama'] }}
    </div>

    @if(!empty($capaian['is_split']))
        @foreach($capaian['sub_grup'] as $namaSub => $indikators)
            <div style="font-weight: bold; margin-top: 8px; margin-bottom: 5px; padding-left: 14px; page-break-after: avoid;">
                {{ $loop->iteration }}. &nbsp; {{ $namaSub }}
            </div>

            <table class="table-rapot">
                <thead>
                    <tr style="font-weight: bold;">
                        <th rowspan="2" style="width: 6%;">NO.</th>
                        <th rowspan="2" style="width: 68%;">INDIKATOR</th>
                        <th colspan="4" style="width: 26%;">CAPAIAN PERKEMBANGAN</th>
                    </tr>
                    <tr style="font-weight: bold;">
                        <th style="width: 6.5%;">BB</th>
                        <th style="width: 6.5%;">MB</th>
                        <th style="width: 6.5%;">BSH</th>
                        <th style="width: 6.5%;">BSB</th>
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
                            <td colspan="6" style="text-align: center; color: #777; font-style: italic; padding: 6px;">
                                Belum ada indikator
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        @endforeach
    @else
        <table class="table-rapot">
            <thead>
                <tr style="font-weight: bold;">
                    <th rowspan="2" style="width: 6%;">NO.</th>
                    <th rowspan="2" style="width: 68%;">INDIKATOR</th>
                    <th colspan="4" style="width: 26%;">CAPAIAN PERKEMBANGAN</th>
                </tr>
                <tr style="font-weight: bold;">
                    <th style="width: 6.5%;">BB</th>
                    <th style="width: 6.5%;">MB</th>
                    <th style="width: 6.5%;">BSH</th>
                    <th style="width: 6.5%;">BSB</th>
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
                        <td colspan="6" style="text-align: center; color: #777; font-style: italic; padding: 6px;">
                            Belum ada indikator
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endif
@endforeach

<div class="page-break"></div>

<div class="title" style="margin-bottom: 15px;">
    <h3>LAPORAN PERKEMBANGAN HAFALAN</h3>
</div>

<table class="table-biodata" style="margin-bottom: 15px; margin-left: 50px; width: 90%; table-layout: fixed; border-collapse: collapse;">
    <tr>
        <td style="width: 15%; vertical-align: top; white-space: nowrap;"><strong>Nama Siswa</strong></td>
        <td style="width: 2%; vertical-align: top;">:</td>
        <td style="width: 41%; vertical-align: top; padding-right: 15px; white-space: normal !important; word-wrap: break-word; overflow-wrap: break-word;">
            {{ $anggotaKelas->siswa->nama_siswa ?? '-' }}
        </td>
        <td style="width: 18%; vertical-align: top; white-space: nowrap;"><strong>Kelompok Usia</strong></td>
        <td style="width: 2%; vertical-align: top;">:</td>
        <td style="width: 22%; vertical-align: top;">{{ $usia }} Tahun</td>
    </tr>
    <tr>
        <td style="vertical-align: top;"><strong>NIS</strong></td>
        <td style="vertical-align: top;">:</td>
        <td style="vertical-align: top; padding-right: 15px;">{{ $anggotaKelas->siswa->nis ?? '-' }}</td>
        <td style="vertical-align: top;"><strong>Tahun Ajaran</strong></td>
        <td style="vertical-align: top;">:</td>
        <td style="vertical-align: top;">{{ $tahunAjaranAktif->tahun_ajaran ?? '2023/2024' }}</td>
    </tr>
    <tr>
        <td style="vertical-align: top;"><strong>NISN</strong></td>
        <td style="vertical-align: top;">:</td>
        <td style="vertical-align: top; padding-right: 15px;">{{ $anggotaKelas->siswa->nisn ?? '-' }}</td>
        <td style="vertical-align: top;"><strong>Semester</strong></td>
        <td style="vertical-align: top;">:</td>
        <td style="vertical-align: top;">{{ $tahunAjaranAktif->semester ?? 'ganjil' }}</td>
    </tr>
</table>

<table class="table-rapot">
    <thead>
        <tr style="font-weight: bold;">
            <th rowspan="2" style="width: 6%;">NO.</th>
            <th rowspan="2" style="width: 68%;">MATERI</th>
            <th colspan="4" style="width: 26%;">CAPAIAN PERKEMBANGAN</th>
        </tr>
        <tr style="font-weight: bold;">
            <th style="width: 6.5%;">BB</th>
            <th style="width: 6.5%;">MB</th>
            <th style="width: 6.5%;">BSH</th>
            <th style="width: 6.5%;">BSB</th>
        </tr>
    </thead>
    <tbody>
        @php
            $arabic = app(\App\Services\ArabicGlyphService::class);
        @endphp
        @foreach($daftarHafalan as $judulHafalan => $materis)
            <tr>
                <td style="font-weight: bold; vertical-align: top;">
                    {{ $loop->iteration }}.
                </td>
                <td class="col-left" style="font-weight: bold;">
                    {{ preg_replace('/^[A-Z]\.\s*/i', '', $judulHafalan) }}
                </td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            @php
                $namaJudulClean = trim(preg_replace('/^[A-Z]\.\s*/i', '', $judulHafalan));
                $namaJudulLower = mb_strtolower($namaJudulClean);
                
                $isKategoriTanpaAnak = in_array($namaJudulLower, ['nama-nama nabi', 'nama-nama malaikat', 'rukun iman', 'praktik wudhu', 'praktik shalat']);
                
                if (!$isKategoriTanpaAnak && $materis->count() === 1) {
                    $namaMateriSingle = mb_strtolower(trim($materis->first()->nama_materi ?? ''));
                    if ($namaMateriSingle === $namaJudulLower) {
                        $isKategoriTanpaAnak = true;
                    }
                }
                
                $isHadits = stripos($judulHafalan, 'hadits') !== false;
                $isTahsin = stripos($judulHafalan, 'tahsin') !== false;
            @endphp

            @if($isKategoriTanpaAnak && $materis->count() > 0)
                @php
                    $materiItem = $materis->first();
                    $itemHafalan = $anggotaKelas?->nilaiHafalan?->first(function($nh) use ($materiItem) {
                        return $nh->materi_id == $materiItem->id;
                    });
                    $nilaiHafalan = $itemHafalan ? strtoupper(trim($itemHafalan->nilai)) : null;
                @endphp
                <tr>
                    <td></td>
                    <td class="col-left" style="padding-left: 12px;">
                        @if($isTahsin)
                            <div>{!! e($materi->nama_materi ?? '-') !!} {{ $itemHafalan->jilid ?? '' }} {{ $itemHafalan->halaman ?? '' }}</div>
                        @else
                            <table class="table-nested">
                                <tr>
                                    <td style="width: 20px;">
                                        {{ $subIndex + 1 }}.
                                    </td>
                                    <td>
                                        @if($isHadits)
                                            @php $lines = explode("\n", str_replace(["\r\n", "\r"], "\n", trim($materi->nama_materi ?? ''))); @endphp
                                            @foreach($lines as $lineIndex => $line)
                                                @if($lineIndex == 1)
                                                    <div style="font-family: 'Amiri', 'DejaVu Sans', sans-serif; font-weight: bold; font-style: normal; font-size: 13pt; text-align: left; padding-left: 18px; margin: 2px 0;">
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
            @else
                <tr>
                    <td style="font-weight: bold; text-align: center; vertical-align: top;">
                        {{ $loop->iteration }}.
                    </td>
                    <td style="font-weight: bold; text-align: left; padding-left: 8px;">
                        {{ $namaJudulClean }}
                    </td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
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
                        <td style="text-align: left; padding-left: 15px;">
                            @if($isTahsin)
                                <div>{!! e($materi->nama_materi ?? '-') !!} {{ $itemHafalan->jilid ?? '' }} {{ $itemHafalan->halaman ?? '' }}</div>
                            @else
                                <table style="width: 100%; border-collapse: collapse; border: none;">
                                    <tr>
                                        <td style="width: 25px; border: none; vertical-align: top; padding: 0; text-align: left;">
                                            {{ $subIndex + 1 }}.
                                        </td>
                                        <td style="border: none; vertical-align: top; padding: 0; text-align: left;">
                                            @if($isHadits)
                                                @php $lines = explode("\n", $materi->nama_materi); @endphp
                                                @foreach($lines as $lineIndex => $line)
                                                    @if($lineIndex == 1)
                                                        <div style="font-style: italic;">{!! e($line) ?? '' !!}</div>
                                                    @else
                                                        <div>{!! e($line) ?? '' !!}</div>
                                                    @endif
                                                @endforeach
                                            @else
                                                {!! nl2br(e($materi->nama_materi ?? '-')) !!}
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            @endif
                        </td>
                        @foreach($opsiNilai as $opsi)
                            <td style="vertical-align: middle;">@if($nilaiHafalan == $opsi){!! $centang !!}@endif</td>
                        @endforeach
                    </tr>
                @empty
                @endforelse
            @endif
        @endforeach
    </tbody>
</table>

<div class="page-break"></div>

<div class="content">
    <h3 style="text-align: center; line-height: 1.6; font-weight: bold; font-size: 18px;">
        LAPORAN KESEHATAN
    </h3>
</div>

<p style="font-weight: bold; margin-top: 10px; margin-bottom: 3px; text-align: left;">I. KEBERSIHAN PRIBADI</p>
<table border="1" cellspacing="0" cellpadding="2" style="width: 100%; border-collapse: collapse; table-layout: fixed; text-align: center;">
    <thead>
        <tr style="font-weight: bold;">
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
            <td style="text-align: left; padding-left: 8px;">Pakaian</td>
            <td>@if(strtolower($anggotaKelas?->kebersihanSiswa?->hasil_pakaian) == 'bersih'){!! $centang !!}@endif</td>
            <td>@if(strtolower($anggotaKelas?->kebersihanSiswa?->hasil_pakaian) == 'kotor'){!! $centang !!}@endif</td>
            <td style="text-align: center;">{{ $anggotaKelas?->kesehatanSiswa?->keterangan }}</td>
        </tr>
        <tr>
            <td>2</td>
            <td style="text-align: left; padding-left: 8px;">Kuku</td>
            <td>@if(strtolower($anggotaKelas?->kebersihanSiswa?->hasil_kuku) == 'bersih'){!! $centang !!}@endif</td>
            <td>@if(strtolower($anggotaKelas?->kebersihanSiswa?->hasil_kuku) == 'kotor'){!! $centang !!}@endif</td>
            <td></td>
        </tr>
        <tr>
            <td>3</td>
            <td style="text-align: left; padding-left: 8px;">Rambut</td>
            <td>@if(strtolower($anggotaKelas?->kebersihanSiswa?->hasil_rambut) == 'bersih'){!! $centang !!}@endif</td>
            <td>@if(strtolower($anggotaKelas?->kebersihanSiswa?->hasil_rambut) == 'kotor'){!! $centang !!}@endif</td>
            <td></td>
        </tr>
        <tr>
            <td>4</td>
            <td style="text-align: left; padding-left: 8px;">Kulit</td>
            <td>@if(strtolower($anggotaKelas?->kebersihanSiswa?->hasil_kulit) == 'bersih'){!! $centang !!}@endif</td>
            <td>@if(strtolower($anggotaKelas?->kebersihanSiswa?->hasil_kulit) == 'kotor'){!! $centang !!}@endif</td>
            <td></td>
        </tr>
    </tbody>
</table>

<p style="font-weight: bold; margin-top: 10px; margin-bottom: 3px; text-align: left;">II. MATA</p>
<table border="1" cellspacing="0" cellpadding="2" style="width: 100%; border-collapse: collapse; table-layout: fixed; text-align: center;">
    <thead>
        <tr style="font-weight: bold;">
            <th style="width: 6%;">NO.</th>
            <th style="width: 54%;">KEADAAN</th>
            <th style="width: 40%;">KETERANGAN</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td rowspan="2" style="vertical-align: middle;">1</td>
            <td style="text-align: left; padding-left: 8px;">
                <div style="display: flex; align-items: center;">
                    <span>Ketajaman penglihatan :</span>
                    <span style="margin-left: 10px;">a. Kanan</span>
                </div>
            </td>
            <td>{{ $anggotaKelas?->kesehatanMata?->ketajaman_kanan ?? '-' }}</td>
        </tr>
        <tr>
            <td style="text-align: left; padding-left: 8px;">
                <div style="display: flex; align-items: center;">
                    <span style="visibility: hidden;">Ketajaman penglihatan :</span>
                    <span style="margin-left: 10px;">b. Kiri</span>
                </div>
            </td>
            <td>{{ $anggotaKelas?->kesehatanMata?->ketajaman_kiri ?? '-' }}</td>
        </tr>
        <tr>
            <td>2</td>
            <td style="text-align: left; padding-left: 8px;">Buta warna</td>
            <td>{{ $anggotaKelas?->kesehatanMata?->buta_warna ?? '-' }}</td>
        </tr>
        <tr>
            <td rowspan="2" style="vertical-align: middle;">3</td>
            <td style="text-align: left; padding-left: 8px;">
                <div style="display: flex; align-items: center;">
                    <span>Radang :</span>
                    <span style="margin-left: 10px;">a. Kanan</span>
                </div>
            </td>
            <td>{{ $anggotaKelas?->kesehatanMata?->radang_kanan ?? '-' }}</td>
        </tr>
        <tr>
            <td style="text-align: left; padding-left: 8px;">
                <div style="display: flex; align-items: center;">
                    <span style="visibility: hidden;">Radang :</span>
                    <span style="margin-left: 10px;">b. Kiri</span>
                </div>
            </td>
            <td>{{ $anggotaKelas?->kesehatanMata?->radang_kiri ?? '-' }}</td>
        </tr>
        <tr>
            <td rowspan="2" style="vertical-align: middle;">4</td>
            <td style="text-align: left; padding-left: 8px;">
                <div style="display: flex; align-items: center;">
                    <span>Juling :</span>
                    <span style="margin-left: 10px;">a. Kanan</span>
                </div>
            </td>
            <td>{{ $anggotaKelas?->kesehatanMata?->juling_kanan ?? '-' }}</td>
        </tr>
        <tr>
            <td style="text-align: left; padding-left: 8px;">
                <div style="display: flex; align-items: center;">
                    <span style="visibility: hidden;">Juling :</span>
                    <span style="margin-left: 10px;">b. Kiri</span>
                </div>
            </td>
            <td>{{ $anggotaKelas?->kesehatanMata?->juling_kiri ?? '-' }}</td>
        </tr>
    </tbody>
</table>

<p style="font-weight: bold; margin-top: 10px; margin-bottom: 3px; text-align: left;">III. TELINGA</p>
<table border="1" cellspacing="0" cellpadding="2" style="width: 100%; border-collapse: collapse; table-layout: fixed; text-align: center;">
    <thead>
        <tr style="font-weight: bold;">
            <th style="width: 6%;">NO.</th>
            <th style="width: 54%;">KEADAAN</th>
            <th style="width: 40%;">KETERANGAN</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td rowspan="2" style="vertical-align: middle;">1</td>
            <td style="text-align: left; padding-left: 8px;">
                <div style="display: flex; align-items: center;">
                    <span>Ketajaman pendengaran :</span>
                    <span style="margin-left: 10px;">a. Kanan</span>
                </div>
            </td>
            <td>{{ $anggotaKelas?->kesehatanTelinga?->pendengaran_kanan ?? '-' }}</td>
        </tr>
        <tr>
            <td style="text-align: left; padding-left: 8px;">
                <div style="display: flex; align-items: center;">
                    <span style="visibility: hidden;">Ketajaman pendengaran :</span>
                    <span style="margin-left: 10px;">b. Kiri</span>
                </div>
            </td>
            <td>{{ $anggotaKelas?->kesehatanTelinga?->pendengaran_kiri ?? '-' }}</td>
        </tr>
        <tr>
            <td rowspan="2" style="vertical-align: middle;">2</td>
            <td style="text-align: left; padding-left: 8px;">
                <div style="display: flex; align-items: center;">
                    <span>Radang :</span>
                    <span style="margin-left: 10px;">a. Kanan</span>
                </div>
            </td>
            <td>{{ $anggotaKelas?->kesehatanTelinga?->radang_kanan ?? '-' }}</td>
        </tr>
        <tr>
            <td style="text-align: left; padding-left: 8px;">
                <div style="display: flex; align-items: center;">
                    <span style="visibility: hidden;">Radang :</span>
                    <span style="margin-left: 10px;">b. Kiri</span>
                </div>
            </td>
            <td>{{ $anggotaKelas?->kesehatanTelinga?->radang_kiri ?? '-' }}</td>
        </tr>
    </tbody>
</table>

<p style="font-weight: bold; margin-top: 10px; margin-bottom: 3px; text-align: left;">IV. GIGI DAN MULUT</p>
<table border="1" cellspacing="0" cellpadding="2" style="width: 100%; border-collapse: collapse; table-layout: fixed;">
    <thead>
        <tr style="font-weight: bold; text-align: center;">
            <th style="width: 6%;">NO.</th>
            <th style="width: 34%;">KEADAAN</th>
            <th style="width: 15%;">BAIK</th>
            <th style="width: 18%;">KURANG BAIK</th>
            <th style="width: 27%;">KETERANGAN</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="text-align: center;">1</td>
            <td style="padding-left: 8px;">Gigi</td>
            <td style="text-align: center;">@if(strtolower($anggotaKelas?->kesehatanGigi?->kesehatan_gigi) == 'baik'){!! $centang !!}@endif</td>
            <td style="text-align: center;">@if(strtolower($anggotaKelas?->kesehatanGigi?->kesehatan_gigi) == 'kurang baik'){!! $centang !!}@endif</td>
            <td style="text-align: center;">{{ $anggotaKelas?->kesehatanGigi?->keterangan }}</td>
        </tr>
        <tr>
            <td style="text-align: center;">2</td>
            <td style="padding-left: 8px;">Mulut</td>
            <td style="text-align: center;">@if(strtolower($anggotaKelas?->kesehatanMulut?->kesehatan_mulut) == 'baik'){!! $centang !!}@endif</td>
            <td style="text-align: center;">@if(strtolower($anggotaKelas?->kesehatanMulut?->kesehatan_mulut) == 'kurang baik'){!! $centang !!}@endif</td>
            <td style="text-align: center;">{{ $anggotaKelas?->kesehatanMulut?->keterangan }}</td>
        </tr>
    </tbody>
</table>

<br>
<table border="1" cellspacing="0" cellpadding="2" style="width: 100%; border-collapse: collapse;">
    <tr>
        <td style="width: 40%; padding-left: 8px; font-weight: bold;">BERAT BADAN</td>
        <td style="width: 60%; padding-left: 8px;">{{ $anggotaKelas?->kondisiTubuh?->berat_badan ?? '-' }} Kg</td>
    </tr>
    <tr>
        <td style="padding-left: 8px; font-weight: bold;">TINGGI BADAN</td>
        <td style="padding-left: 8px;">{{ $anggotaKelas?->kondisiTubuh?->tinggi_badan ?? '-' }} Cm</td>
    </tr>
</table>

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
                            NUPTK. {{ $anggotaKelas->kelas->waliKelas->nip ?? '-' }}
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
                <div>NUPTK. {{ $tahunAjaranAktif->nuptk ?? '-' }}</div>
            </td>
        </tr>
    </table>
</div>

<div class="page-break"></div>

                {{-- ===================== NARASI CATATAN 20 SIKAP MULIA ===================== --}}
            <div style="text-align: center; margin-bottom: 18px;">
                <h3 style="font-size: 14pt; font-weight: bold; margin: 0; color: #000;">
                    Catatan 20 Sikap Mulia
                </h3>
            </div>

            <div style="font-size: 11.5pt; color: #000; margin-bottom: 22px;">
                {!! $narasiSikapMulia !!}
            </div>


            <div class="invoice-box">
                    <table style="width: 100%; border-collapse: collapse; border: 1px solid black;">
                        <tr>
                            <td style="width: 60%; border: 1px solid black; padding: 8px; vertical-align: top;">
                                <div style="text-align: center; font-weight: bold; margin-bottom: 8px;">Catatan Guru</div>
                                <div style="text-align: justify; line-height: 1.4; font-size: 11pt;">
                                    {{ $anggotaKelas->catatanSikap->catatan_sikap ?? '-' }}
                                </div>
                            </td>
                            <td style="width: 40%; border: 1px solid black; padding: 8px; text-align: center; vertical-align: middle;">
                                <div style="font-weight: bold; margin-bottom: 70px;">Tanda tangan Guru</div>
                                <div style="display: inline-block; text-align: center;">
                                    <div style="font-weight: bold; border-bottom: 1px solid black; padding-bottom: 1px; display: inline-block;">
                                        {{ $anggotaKelas->kelas->waliKelas->nama_guru ?? '-' }}
                                    </div>
                                    <div style="margin-top: 2px;">
                                        NUPTK. {{ $anggotaKelas->kelas->waliKelas->nip ?? '-' }}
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
                            <div>NUPTK. {{ $tahunAjaranAktif->nuptk ?? '-' }}</div>
                        </td>
                    </tr>
                </table>

                <div class="page-break"></div>

                                    {{-- ===================== CATATAN 20 SIKAP MULIA ===================== --}}
                    <div style="text-align: center; margin-bottom: 12px;">
                        <h3 style="font-size: 14pt; font-weight: bold; margin: 0; color: #000;">
                            Catatan 20 Sikap Mulia
                        </h3>
                    </div>

                    <table class="table-rapot" style="font-size: 11pt; color: #000;">
                        <thead>
                            <tr style="font-weight: bold; text-align: center;">
                                <th style="width: 6%; padding: 6px 4px;">No</th>
                                <th style="width: 21%; padding: 6px;">Sikap Mulia</th>
                                <th style="width: 63%; padding: 6px;">Indikator Perilaku yang Diamati</th>
                                <th style="width: 10%; padding: 6px;">Ceklis</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sikapMulias as $sikapMulia)
                                @php
                                    $itemSikap = $anggotaKelas?->nilaiSikapMulia?->first(function($ns) use ($sikapMulia) {
                                        return $ns->sikap_mulia_id == $sikapMulia->id;
                                    });
                                    $isChecked = $itemSikap && (bool) $itemSikap->nilai;

                                    $namaSikap = $sikapMulia->sikap->nama_sikap
                                        ?? $sikapMulia->sikap->sikap
                                        ?? $sikapMulia->sikap_id
                                        ?? '-';
                                @endphp
                                <tr>
                                    <td style="vertical-align: top; padding: 5px 4px;">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td class="col-left" style="vertical-align: top;">
                                        {{ $namaSikap }}
                                    </td>
                                    <td class="col-justify" style="vertical-align: top;">
                                        {{ $sikapMulia->indikator_sikap }}
                                    </td>
                                    <td style="vertical-align: top; padding: 4px 6px;">
                                        <span style="font-family: 'DejaVu Sans', sans-serif; font-size: 13pt; line-height: 1;">
                                            {!! $isChecked ? '&#9745;' : '&#9744;' !!}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="text-align: center; color: #777; font-style: italic; padding: 8px;">
                                        Belum ada data sikap mulia
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
            </div>
        </div>

</body>
</html>