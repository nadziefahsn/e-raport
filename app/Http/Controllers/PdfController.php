<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Siswa;
use App\Models\Karakter;
use App\Models\Kehadiran;
use App\Models\KriteriaPenilaian;
use App\Models\Sekolah;
use App\Models\AnggotaKelas;
use App\Models\TahunAjaran;
use App\Models\CapaianPerkembangan;
use App\Models\Hafalan;
use App\Services\NarasiRaportService;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;

class PdfController extends Controller
{
    public function index(Request $request)
    {
        $anggotaKelasId = $request->input('anggota_id');
        $tahunAjarans = TahunAjaran::latest()->first();

        if (!$anggotaKelasId) {
            $anggotaKelas = AnggotaKelas::first();

            if (!$anggotaKelas) {
                return redirect()->back()->with('error', 'Data anggota kelas tidak ditemukan.');
            }

            $anggotaKelasId = $anggotaKelas->id;
        }

        return $this->show($request, $anggotaKelasId);
    }

    public function show(Request $request, string $id)
    {
        try {
            $decryptedId = Crypt::decrypt($id);
        } catch (DecryptException $e) {
            $decryptedId = $id;
        }

        $pdfOptions = [
            'isRemoteEnabled' => true,
            'isHtml5ParserEnabled' => true,
            'chroot' => public_path(),
        ];

        $sekolah = Sekolah::first();
        $karakters = Karakter::all();
        $kehadirans = Kehadiran::all();
        $tahun_ajarans = TahunAjaran::all(); 
        $kriterias = KriteriaPenilaian::all();
        
        $anggotaKelas = AnggotaKelas::with([
            'siswa',
            'kelas.tahunAjaran',
            'nilaiKarakter',
            'hasilCapaian',
            'nilaiHafalan', 
            'kehadiran',
            'kebersihanSiswa',
            'kesehatanMata',
            'kesehatanTelinga',
            'kesehatanGigi',
            'kesehatanMulut',
            'kondisiTubuh'
        ])->findOrFail($decryptedId);

        $tahunAjaranId = $anggotaKelas->kelas->tahun_ajaran_id ?? null;

        $karakters = Karakter::where('tahun_ajaran_id', $tahunAjaranId)->get();

        $siswa = $anggotaKelas->siswa;

        $namaKelas = $anggotaKelas->kelas->rombel ?? '';
        $rombelUpper = strtoupper($namaKelas);

        if (str_contains($rombelUpper, 'B')) {
            $jenjangTujuan = 'TK B';
            $usia = '5-6';
        } elseif (str_contains($rombelUpper, 'A')) {
            $jenjangTujuan = 'TK A';
            $usia = '4-5';
        } else {
            $jenjangTujuan = 'PG';
            $usia = '3-4';
        }

        $kelasId = $anggotaKelas->kelas_id;
        
        $capaianPerkembangan = CapaianPerkembangan::with(['indikators' => function ($query) use ($jenjangTujuan, $tahunAjaranId) {
            $query->when($jenjangTujuan, function ($q) use ($jenjangTujuan) {
                $q->where('jenjang', $jenjangTujuan);
            })
            ->when($tahunAjaranId, function ($q) use ($tahunAjaranId) {
                $q->where('tahun_ajaran_id', $tahunAjaranId);
            })
            ->with('indikatorCapaian');
        }])->get();

        $daftarCapaian = [];
        $narasiCapaian = [];
        $narasiService = new NarasiRaportService();
        $abjad = range('A', 'Z');

        $grupElemen = [
            'Nilai Agama dan Budi Pekerti'   => collect(),
            'Jati Diri'                      => collect(),
            'Dasar-dasar Literasi dan STEAM' => collect(),
        ];

        foreach ($capaianPerkembangan as $index => $kategori) {
            $prefix = isset($abjad[$index]) ? $abjad[$index] . '. ' : '';
            $namaJudul = $kategori->capaian_perkembangan ?? 'KATEGORI';
            $keyJudul = $prefix . strtoupper($namaJudul);

            $daftarCapaian[$keyJudul] = $kategori->indikators;

            $judulLower = mb_strtolower(trim($namaJudul));

            if (
                str_contains($judulLower, 'aqidah') ||
                str_contains($judulLower, 'ibadah') ||
                str_contains($judulLower, 'akhlaq') ||
                str_contains($judulLower, 'akhlak') ||
                str_contains($judulLower, 'quran') ||
                str_contains($judulLower, 'keagamaan') ||
                str_contains($judulLower, 'agama')
            ) {
                $grupElemen['Nilai Agama dan Budi Pekerti'] = $grupElemen['Nilai Agama dan Budi Pekerti']->merge($kategori->indikators);
            } elseif (
                str_contains($judulLower, 'disiplin') ||
                str_contains($judulLower, 'kendali diri') ||
                str_contains($judulLower, 'kesehatan') ||
                str_contains($judulLower, 'kebugaran') ||
                str_contains($judulLower, 'jati diri')
            ) {
                $grupElemen['Jati Diri'] = $grupElemen['Jati Diri']->merge($kategori->indikators);
            } else {
                $grupElemen['Dasar-dasar Literasi dan STEAM'] = $grupElemen['Dasar-dasar Literasi dan STEAM']->merge($kategori->indikators);
            }
        }

        foreach ($grupElemen as $judulElemen => $kumpulanIndikator) {
            $narasiCapaian[$judulElemen] = $narasiService->buatNarasiPerKategori(
                $judulElemen,
                $kumpulanIndikator,
                $anggotaKelas->hasilCapaian
            );
        }

        $hafalans = Hafalan::with(['materis' => function ($query) use ($jenjangTujuan, $tahunAjaranId) {
            $query->when($jenjangTujuan, function ($q) use ($jenjangTujuan) {
                $q->where('jenjang', $jenjangTujuan);
            })
            ->when($tahunAjaranId, function ($q) use ($tahunAjaranId) {
                $q->where('tahun_ajaran_id', $tahunAjaranId);
            });
        }])->get();

        $daftarHafalan = [];
        foreach ($hafalans as $index => $hafalan) {
            $prefix = isset($abjad[$index]) ? $abjad[$index] . '. ' : '';
            $namaJudul = $hafalan->capaian_hafalan ?? 'KATEGORI HAFALAN';
            $keyJudul = $prefix . strtoupper($namaJudul);

            $daftarHafalan[$keyJudul] = $hafalan->materis;
        }

        $tahunAjaranAktif = TahunAjaran::latest()->first();

        $pdf = Pdf::loadView('pdf.rapot', compact(
            'sekolah',
            'karakters',
            'kehadirans',
            'kriterias',
            'anggotaKelas',
            'siswa',
            'jenjangTujuan',
            'usia', 
            'daftarCapaian',
            'narasiCapaian',
            'daftarHafalan', 
            'tahunAjaranAktif'
        ))->setPaper('A4', 'portrait')
        ->setOption($pdfOptions);

        $namaKelasClean = $namaKelas ?: 'Kelas';
        $namaSiswa = $siswa->nama_siswa ?? 'Siswa';
        
        $fileName = trim($namaKelasClean) . '_' . trim($namaSiswa) . '.pdf';

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
        ]);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}