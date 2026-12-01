<?php

namespace App\Http\Controllers;

use App\Models\AnggotaKelas;
use App\Models\CapaianPerkembangan;
use App\Models\NarasiRaport;
use App\Models\SikapMulia;
use App\Services\NarasiRaportService;
use Illuminate\Http\Request;

class NarasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AnggotaKelas $anggotaKelas)
    {
        $anggotaKelas->load([
            'siswa',
            'kelas.tahunAjaran',
            'hasilCapaian',
            'nilaiSikapMulia',
            'narasiRaport',
        ]);

        $tersimpan = $anggotaKelas->narasiRaport;

        $tahunAjaranId = $anggotaKelas->kelas->tahun_ajaran_id ?? null;
        $rombelUpper = strtoupper($anggotaKelas->kelas->rombel ?? '');

        if (str_contains($rombelUpper, 'B')) {
            $jenjangTujuan = 'TK B';
        } elseif (str_contains($rombelUpper, 'A')) {
            $jenjangTujuan = 'TK A';
        } else {
            $jenjangTujuan = 'PG';
        }

        $rawSemester = mb_strtolower(trim((string) ($anggotaKelas->kelas->tahunAjaran->semester ?? '1')));
        $semesterAktif = str_contains($rawSemester, 'genap') ? '2' : '1';

        $narasiService = new NarasiRaportService();

        $bersihkanHtml = function (string $html): string {
            $teks = str_replace(['</p>', '<br>', '<br/>', '<br />'], "\n\n", $html);
            return trim(strip_tags($teks));
        };

        $capaianPerkembangan = CapaianPerkembangan::with(['indikators' => function ($q) use ($jenjangTujuan, $tahunAjaranId) {
            $q->when($jenjangTujuan, fn ($query) => $query->where('jenjang', $jenjangTujuan))
              ->when($tahunAjaranId, fn ($query) => $query->where('tahun_ajaran_id', $tahunAjaranId));
        }])->get();

        $grupElemen = [
            'nilai_agama'    => collect(),
            'jati_diri'      => collect(),
            'literasi_steam' => collect(),
        ];

        foreach ($capaianPerkembangan as $kategori) {
            $judulLower = mb_strtolower(trim($kategori->capaian_perkembangan ?? ''));

            if (
                str_contains($judulLower, 'beriman') ||
                str_contains($judulLower, 'bertaqwa') ||
                str_contains($judulLower, 'berakhlak')
            ) {
                $grupElemen['nilai_agama'] = $grupElemen['nilai_agama']->merge($kategori->indikators);
            } elseif (
                str_contains($judulLower, 'inklusif') ||
                str_contains($judulLower, 'berbudaya') ||
                str_contains($judulLower, 'nasionalis') ||
                str_contains($judulLower, 'berukhuwah') ||
                str_contains($judulLower, 'peduli') ||
                str_contains($judulLower, 'kepribadian') ||
                str_contains($judulLower, 'matang')
            ) {
                $grupElemen['jati_diri'] = $grupElemen['jati_diri']->merge($kategori->indikators);
            } else {
                $grupElemen['literasi_steam'] = $grupElemen['literasi_steam']->merge($kategori->indikators);
            }
        }

        $sikapMulias = SikapMulia::with('sikap')
            ->when($jenjangTujuan, fn ($q) => $q->where('jenjang', $jenjangTujuan))
            ->when($tahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $tahunAjaranId))
            ->orderBy('id', 'asc')
            ->get();

        $dataNarasi = [
            'nilai_agama' => !empty($tersimpan?->nilai_agama)
                ? $tersimpan->nilai_agama
                : $bersihkanHtml($narasiService->buatNarasiPerKategori('Nilai Agama dan Budi Pekerti', $grupElemen['nilai_agama'], $anggotaKelas->hasilCapaian, $semesterAktif)),

            'jati_diri' => !empty($tersimpan?->jati_diri)
                ? $tersimpan->jati_diri
                : $bersihkanHtml($narasiService->buatNarasiPerKategori('Jati Diri', $grupElemen['jati_diri'], $anggotaKelas->hasilCapaian, $semesterAktif)),

            'literasi_steam' => !empty($tersimpan?->literasi_steam)
                ? $tersimpan->literasi_steam
                : $bersihkanHtml($narasiService->buatNarasiPerKategori('Dasar-dasar Literasi dan STEAM', $grupElemen['literasi_steam'], $anggotaKelas->hasilCapaian, $semesterAktif)),

            'sikap_mulia' => !empty($tersimpan?->sikap_mulia)
                ? $tersimpan->sikap_mulia
                : $bersihkanHtml($narasiService->buatNarasiSikapMulia($sikapMulias, $anggotaKelas->nilaiSikapMulia)),
        ];

        return view('narasi.edit', compact('anggotaKelas', 'dataNarasi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AnggotaKelas $anggotaKelas)
    {
        $validated = $request->validate([
            'nilai_agama'    => 'required|string',
            'jati_diri'      => 'required|string',
            'literasi_steam' => 'required|string',
            'sikap_mulia'    => 'required|string',
        ]);

        NarasiRaport::updateOrCreate(
            ['anggota_kelas_id' => $anggotaKelas->id],
            $validated
        );

        return redirect()
            ->route('narasi.edit', $anggotaKelas->id)
            ->with('success', 'Narasi raport berhasil disimpan!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AnggotaKelas $anggotaKelas)
    {
        $anggotaKelas->narasiRaport?->delete();

        return redirect()
            ->route('narasi.edit', $anggotaKelas->id)
            ->with('success', 'Narasi berhasil dikembalikan ke bawaan otomatis sistem.');
    }

}
