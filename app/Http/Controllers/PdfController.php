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
                'nilaiSikapMulia', 
                'narasiRaport',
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
                $judulLower = mb_strtolower(trim($namaJudul));

                $isCerdasBernalar = str_contains($judulLower, 'cerdas') || str_contains($judulLower, 'bernalar');

                if ($isCerdasBernalar) {
                    $judulUtama = $prefix . ucwords(mb_strtolower($namaJudul), " \t\r\n\f\v-");

                    $subGrup = [
                        'Cerdas'                      => collect(),
                        'Bernalar Kritis dan Digital' => collect(),
                    ];

                    foreach ($kategori->indikators as $indikator) {
                        $kodeUpper = strtoupper(trim((string) ($indikator->kode ?? '')));

                        if (str_starts_with($kodeUpper, 'BK')) {
                            $subGrup['Bernalar Kritis dan Digital']->push($indikator);
                        } elseif (str_starts_with($kodeUpper, 'C')) {
                            $subGrup['Cerdas']->push($indikator);
                        }
                    }

                    $daftarCapaian[] = [
                        'is_split'    => true,
                        'judul_utama' => $judulUtama,
                        'sub_grup'    => $subGrup,
                    ];
                } else {
                    $daftarCapaian[] = [
                        'is_split'    => false,
                        'judul_utama' => $prefix . strtoupper($namaJudul),
                        'indikators'  => $kategori->indikators,
                    ];
                }

                if (
                    str_contains($judulLower, 'beriman') ||
                    str_contains($judulLower, 'bertaqwa') ||
                    str_contains($judulLower, 'berakhlak')
                ) {
                    $grupElemen['Nilai Agama dan Budi Pekerti'] = $grupElemen['Nilai Agama dan Budi Pekerti']->merge($kategori->indikators);
                }
                elseif (
                    str_contains($judulLower, 'inklusif') ||
                    str_contains($judulLower, 'berbudaya') ||
                    str_contains($judulLower, 'nasionalis') ||
                    str_contains($judulLower, 'berukhuwah') ||
                    str_contains($judulLower, 'peduli') ||
                    str_contains($judulLower, 'kepribadian') ||
                    str_contains($judulLower, 'matang')
                ) {
                    $grupElemen['Jati Diri'] = $grupElemen['Jati Diri']->merge($kategori->indikators);
                }
                else {
                    $grupElemen['Dasar-dasar Literasi dan STEAM'] = $grupElemen['Dasar-dasar Literasi dan STEAM']->merge($kategori->indikators);
                }
            }

            $rawSemester = mb_strtolower(trim((string) ($anggotaKelas->kelas->tahunAjaran->semester ?? '1')));
            $semesterAktif = str_contains($rawSemester, 'genap') ? '2' : '1';

            $narasiTersimpan = $anggotaKelas->narasiRaport;
            $mapKolomDb = [
                'Nilai Agama dan Budi Pekerti'   => 'nilai_agama',
                'Jati Diri'                      => 'jati_diri',
                'Dasar-dasar Literasi dan STEAM' => 'literasi_steam',
            ];

            foreach ($grupElemen as $judulElemen => $kumpulanIndikator) {
                $kolom = $mapKolomDb[$judulElemen] ?? null;

                if ($kolom && !empty(trim((string) ($narasiTersimpan->$kolom ?? '')))) {
                    $paragraf = array_filter(explode("\n", trim($narasiTersimpan->$kolom)));
                    $narasiCapaian[$judulElemen] = collect($paragraf)
                        ->map(fn($p) => '<p style="text-align: justify; text-indent: 25px; margin: 0 0 8px 0; line-height: 1.55;">' . e(trim($p)) . '</p>')
                        ->implode('');
                } else {
                    $narasiCapaian[$judulElemen] = $narasiService->buatNarasiPerKategori(
                        $judulElemen,
                        $kumpulanIndikator,
                        $anggotaKelas->hasilCapaian,
                        (string) $semesterAktif
                    );
                }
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
                $keyJudul = $prefix . ucwords(mb_strtolower($namaJudul), " \t\r\n\f\v-");
                $daftarHafalan[$keyJudul] = $hafalan->materis;
            }

            $tahunAjaranAktif = TahunAjaran::latest()->first();

            $sikapMulias = \App\Models\SikapMulia::with('sikap')
                ->when($jenjangTujuan, function ($q) use ($jenjangTujuan) {
                    $q->where('jenjang', $jenjangTujuan);
                })
                ->when($tahunAjaranId, function ($q) use ($tahunAjaranId) {
                    $q->where('tahun_ajaran_id', $tahunAjaranId);
                })
                ->orderBy('id', 'asc')
                ->get();
            
            if (!empty(trim((string) ($narasiTersimpan->sikap_mulia ?? '')))) {
                $paragrafSikap = array_filter(explode("\n", trim($narasiTersimpan->sikap_mulia)));
                $narasiSikapMulia = collect($paragrafSikap)
                    ->map(fn($p) => '<p style="text-align: justify; text-indent: 25px; margin: 0 0 8px 0; line-height: 1.55;">' . e(trim($p)) . '</p>')
                    ->implode('');
            } else {
                $narasiSikapMulia = $narasiService->buatNarasiSikapMulia(
                    $sikapMulias,
                    $anggotaKelas->nilaiSikapMulia
                );
            }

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
                'sikapMulias',
                'narasiSikapMulia',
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