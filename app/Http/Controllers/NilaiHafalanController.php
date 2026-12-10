<?php

namespace App\Http\Controllers;

use App\Models\NilaiHafalan;
use App\Models\Hafalan;
use App\Models\TahunAjaran;
use App\Models\Materi;
use App\Models\MateriHafalan;
use App\Models\Kelas;
use App\Models\AnggotaKelas;
use App\Http\Requests\NilaiHafalanUpdateRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class NilaiHafalanController extends Controller
{
    private function getCategoryDetails($segment = null)
    {
        if (!$segment) {
            $segment = request()->segment(2) ?? 'materi-hafalan';
        }
        
        $kategoriSlug = str_replace(['materi-', 'hafalan-', 'nilai-'], '', $segment);

        $keywordMapping = [
            'tahsin'               => 'tahsin',
            'doa-harian'           => 'doa harian',      
            'tahfidz-alquran'      => 'tahfidz al-quran',  
            'hadits'               => 'hadits',          
            'praktik'       => ['nama-nama nabi', 'rukun iman', 'wudhu', 'shalat'], 
            'meniru-gerakan-wudhu' => 'meniru gerakan wudhu',
        ];

        $keywords = $keywordMapping[$kategoriSlug] ?? 'hafalan';

        $query = DB::table('hafalans');
        if (is_array($keywords)) {
            foreach ($keywords as $index => $kw) {
                if ($index === 0) {
                    $query->where('capaian_hafalan', 'like', '%' . $kw . '%');
                } else {
                    $query->orWhere('capaian_hafalan', 'like', '%' . $kw . '%');
                }
            }
        } else {
            $query->where('capaian_hafalan', 'like', '%' . $keywords . '%');
        }

        $capaianIds = $query->pluck('id')->toArray();

        return [
            'slug' => $kategoriSlug,
            'ids'  => $capaianIds,
            'name' => ucwords(str_replace('-', ' ', $kategoriSlug))
        ];
    }

    private function resolveJenjang(Kelas $kelas): string
    {
        $rombelUpper = strtoupper($kelas->rombel . ' ' . $kelas->nama_kelas);
        if (str_contains($rombelUpper, 'B')) {
            return 'TK B';
        }
        if (str_contains($rombelUpper, 'A')) {
            return 'TK A';
        }

        return 'PG';
    }

    /**
     * @param array{slug: string, ids: array<int, int|string>, name: string} $catInfo
     * @return array<int, int>
     */
    private function getTahsinMateriIds(array $catInfo): array
    {
        return Materi::where(function ($query) use ($catInfo) {
            if (!empty($catInfo['ids'])) {
                $query->whereIn('capaian_hafalan_id', $catInfo['ids'])
                    ->orWhere('nama_materi', 'like', '%' . $catInfo['name'] . '%');
            } else {
                $query->where('nama_materi', 'like', '%' . $catInfo['name'] . '%');
            }
        })
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    /**
     * @param array{slug: string, ids: array<int, int|string>, name: string} $catInfo
     */
    private function resolveTahsinMateriId(array $catInfo, ?Kelas $kelas, ?TahunAjaran $tahunAjaranAktif): ?int
    {
        $baseQuery = fn () => Materi::where(function ($query) use ($catInfo) {
            if (!empty($catInfo['ids'])) {
                $query->whereIn('capaian_hafalan_id', $catInfo['ids'])
                    ->orWhere('nama_materi', 'like', '%' . $catInfo['name'] . '%');
            } else {
                $query->where('nama_materi', 'like', '%' . $catInfo['name'] . '%');
            }
        });

        if ($kelas && $tahunAjaranAktif) {
            $match = $baseQuery()
                ->where('jenjang', $this->resolveJenjang($kelas))
                ->where('tahun_ajaran_id', $tahunAjaranAktif->id)
                ->first();
            if ($match) {
                return (int) $match->id;
            }
        }

        if ($tahunAjaranAktif) {
            $match = $baseQuery()->where('tahun_ajaran_id', $tahunAjaranAktif->id)->first();
            if ($match) {
                return (int) $match->id;
            }
        }

        $fallback = $baseQuery()->first();

        return $fallback ? (int) $fallback->id : null;
    }

    private function normalizeNullableString(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim((string) $value);

        return $trimmed === '' ? null : $trimmed;
    }

    public function index(Request $request, $slug = null)
    {
        $tahunAjaranAktif = TahunAjaran::latest()->first();
        if (!$tahunAjaranAktif) {
            return redirect()->route('dashboard');
        }
        
        $user = auth()->user();
        
        $catInfo = $this->getCategoryDetails($slug);
        $namaKategori = $catInfo['name'];
        $kategori = $catInfo['slug'];

        $kelas = null;
        $anggotaKelas = collect();
        $guruId = null;

        if ($user->hasRole('guru')) {
            $guruId = $user->guru?->id;

            $kelas = Kelas::whereTahunAjaranId($tahunAjaranAktif->id)
                ->where(function ($query) use ($guruId) {
                    $query->where('wali_kelas_id', $guruId)
                        ->orWhere('pendamping_id', $guruId);    
                })
                ->first();
        } else {
            $kelas = Kelas::whereTahunAjaranId($tahunAjaranAktif->id)
                ->orderBy('rombel', 'asc')
                ->first();
        }

        if (!$kelas) {
            return view('nilai_hafalans.index', [
                'kelas'           => null,
                'guruId'          => $guruId,
                'masterHafalan'   => collect(),
                'anggotaKelas'    => collect(),
                'namaKategori'    => $namaKategori,
                'kategori'        => $kategori,
                'tahsinMateriIds' => [],
            ]);
        }

        $anggotaKelas = AnggotaKelas::where('kelas_id', $kelas->id)
            ->with(['siswa', 'nilaiHafalan'])
            ->get();

        $jenjangTujuan = $this->resolveJenjang($kelas);

        $masterMateri = Materi::where('jenjang', $jenjangTujuan)
            ->whereTahunAjaranId($tahunAjaranAktif->id)
            ->where(function($query) use ($catInfo, $kategori) {
                if ($kategori === 'praktik') {
                    $query->where('kode', 'like', 'PI-%');
                } else {
                    $query->whereIn('capaian_hafalan_id', $catInfo['ids'])
                          ->orWhere('nama_materi', 'like', '%' . $catInfo['name'] . '%');
                }
            })
            ->get();

        foreach ($masterMateri as $master) {
            MateriHafalan::firstOrCreate([
                'kelas_id'  => $kelas->id,
                'materi_id' => $master->id,
            ]);
        }

        $masterHafalan = MateriHafalan::where('kelas_id', $kelas->id)
            ->whereHas('materi', function($query) use ($tahunAjaranAktif, $jenjangTujuan, $catInfo, $kategori) {
                $query->where('jenjang', $jenjangTujuan)
                    ->whereTahunAjaranId($tahunAjaranAktif->id)
                    ->where(function($q) use ($catInfo, $kategori) {
                        if ($kategori === 'praktik') {
                            $q->where('kode', 'like', 'PI-%');
                        } else {
                            $q->whereIn('capaian_hafalan_id', $catInfo['ids'])
                              ->orWhere('nama_materi', 'like', '%' . $catInfo['name'] . '%');
                        }
                    });
            })
            ->with('materi.capaianHafalan')
            ->get()
            ->unique('materi_id')
            ->values();

        $tahsinMateriIds = $kategori === 'tahsin'
            ? $this->getTahsinMateriIds($catInfo)
            : [];

        return view('nilai_hafalans.index', [
            'anggotaKelas'    => $anggotaKelas,
            'kelas'           => $kelas,
            'guruId'          => $guruId,
            'masterHafalan'   => $masterHafalan,
            'namaKategori'    => $namaKategori,
            'kategori'        => $kategori,
            'tahsinMateriIds' => $tahsinMateriIds,
        ]);
    }
    
    public function create()
    {
    }

    public function store(NilaiHafalanUpdateRequest $request)
    {
        $data = $request->validated();

        $guruId = $data['guru_id'] ?? null;
        $kelasId = $data['kelas_id'] ?? null;
        $kategori = $data['kategori'] ?? null;
        $nilaiData = $data['nilai'] ?? [];

        $tahsinJilid = $data['tahsin_jilid'] ?? [];
        $tahsinHalaman = $data['tahsin_halaman'] ?? [];
        $tahsinNilai = $data['tahsin_nilai'] ?? [];

        DB::transaction(function () use ($kategori, $kelasId, $nilaiData, $tahsinJilid, $tahsinHalaman, $tahsinNilai) {
            $now = now();

            if ($kategori !== 'tahsin' && !empty($nilaiData)) {
                $anggotaIds = array_map('intval', array_keys($nilaiData));
                $materiIds = [];
                foreach ($nilaiData as $materiArray) {
                    if (is_array($materiArray)) {
                        foreach (array_keys($materiArray) as $materiId) {
                            $materiIds[(int) $materiId] = true;
                        }
                    }
                }
                $materiIds = array_keys($materiIds);

                if (empty($anggotaIds) || empty($materiIds)) {
                    return;
                }

                $existingMap = NilaiHafalan::whereIn('anggota_kelas_id', $anggotaIds)
                    ->whereIn('materi_id', $materiIds)
                    ->orderBy('id')
                    ->get()
                    ->groupBy(fn (NilaiHafalan $row) => $row->anggota_kelas_id . ':' . $row->materi_id);

                $toInsert = [];

                foreach ($nilaiData as $anggotaKelasId => $materiArray) {
                    if (!is_array($materiArray)) {
                        continue;
                    }

                    $anggotaIdInt = (int) $anggotaKelasId;

                    foreach ($materiArray as $materiId => $nilaiValue) {
                        $materiIdInt = (int) $materiId;
                        $nilaiClean = $this->normalizeNullableString($nilaiValue);
                        $key = $anggotaIdInt . ':' . $materiIdInt;
                        $existingRows = $existingMap->get($key);

                        if ($nilaiClean === null) {
                            if ($existingRows && $existingRows->isNotEmpty()) {
                                NilaiHafalan::whereIn('id', $existingRows->pluck('id'))->delete();
                            }
                            continue;
                        }

                        if ($existingRows && $existingRows->isNotEmpty()) {
                            $needsUpdate = $existingRows->contains(fn (NilaiHafalan $row) => $row->nilai !== $nilaiClean);
                            if ($needsUpdate) {
                                NilaiHafalan::whereIn('id', $existingRows->pluck('id'))->update([
                                    'nilai'      => $nilaiClean,
                                    'updated_at' => $now,
                                ]);
                            }
                            continue;
                        }

                        $toInsert[] = [
                            'anggota_kelas_id' => $anggotaIdInt,
                            'materi_id'        => $materiIdInt,
                            'nilai'            => $nilaiClean,
                            'created_at'       => $now,
                            'updated_at'       => $now,
                        ];
                    }
                }

                foreach (array_chunk($toInsert, 200) as $chunk) {
                    NilaiHafalan::insert($chunk);
                }
            }

            if ($kategori === 'tahsin') {
                $allSiswaIds = array_values(array_unique(array_map('intval', array_merge(
                    array_keys($tahsinJilid),
                    array_keys($tahsinHalaman),
                    array_keys($tahsinNilai)
                ))));

                if (empty($allSiswaIds)) {
                    return;
                }

                $catInfo = $this->getCategoryDetails($kategori);
                $tahunAjaranAktif = TahunAjaran::latest()->first();
                $kelas = $kelasId
                    ? Kelas::find($kelasId)
                    : AnggotaKelas::with('kelas')->find($allSiswaIds[0])?->kelas;

                $allTahsinMateriIds = $this->getTahsinMateriIds($catInfo);
                $tahsinMateriId = $this->resolveTahsinMateriId($catInfo, $kelas, $tahunAjaranAktif);

                $existingBySiswa = NilaiHafalan::whereIn('anggota_kelas_id', $allSiswaIds)
                    ->where(function ($query) use ($allTahsinMateriIds) {
                        $query->where(function ($q) {
                            $q->whereNotNull('jilid')->where('jilid', '!=', '');
                        })->orWhere(function ($q) {
                            $q->whereNotNull('halaman')->where('halaman', '!=', '');
                        })->orWhereNull('materi_id');
                        if (!empty($allTahsinMateriIds)) {
                            $query->orWhereIn('materi_id', $allTahsinMateriIds);
                        }
                    })
                    ->orderBy('id')
                    ->get()
                    ->groupBy('anggota_kelas_id');

                $toInsert = [];

                foreach ($allSiswaIds as $anggotaKelasId) {
                    $jilidVal = $this->normalizeNullableString($tahsinJilid[$anggotaKelasId] ?? null);
                    $halamanVal = $this->normalizeNullableString($tahsinHalaman[$anggotaKelasId] ?? null);
                    $nilaiVal = $this->normalizeNullableString($tahsinNilai[$anggotaKelasId] ?? null);
                    $existingRows = $existingBySiswa->get($anggotaKelasId);

                    if ($jilidVal === null && $halamanVal === null && $nilaiVal === null) {
                        if ($existingRows && $existingRows->isNotEmpty()) {
                            NilaiHafalan::whereIn('id', $existingRows->pluck('id'))->delete();
                        }
                        continue;
                    }

                    if ($existingRows && $existingRows->isNotEmpty()) {
                        $targetRow = $existingRows->last();
                        $targetRow->update([
                            'materi_id' => $tahsinMateriId,
                            'jilid'     => $jilidVal,
                            'halaman'   => $halamanVal,
                            'nilai'     => $nilaiVal,
                        ]);

                        $duplicateIds = $existingRows->pluck('id')->reject(fn ($id) => $id === $targetRow->id);
                        if ($duplicateIds->isNotEmpty()) {
                            NilaiHafalan::whereIn('id', $duplicateIds)->delete();
                        }
                        continue;
                    }

                    $toInsert[] = [
                        'anggota_kelas_id' => $anggotaKelasId,
                        'materi_id'        => $tahsinMateriId,
                        'jilid'            => $jilidVal,
                        'halaman'          => $halamanVal,
                        'nilai'            => $nilaiVal,
                        'created_at'       => $now,
                        'updated_at'       => $now,
                    ];
                }

                foreach (array_chunk($toInsert, 200) as $chunk) {
                    NilaiHafalan::insert($chunk);
                }
            }
        });

        return redirect()
            ->route('nilai-hafalan.kategori', ['slug' => $kategori, 'guru_id' => $guruId])
            ->with('success', 'Data nilai hafalan berhasil disimpan.');
    }

    public function show(NilaiHafalan $nilaiHafalan)
    {
    }

    public function edit(NilaiHafalan $nilaiHafalan)
    {
    }

    public function update(NilaiHafalanUpdateRequest $request, $id = null)
    {
        return $this->store($request);
    }

    public function destroy(NilaiHafalan $nilaiHafalan)
    {
    }
}