<?php

namespace Tests\Feature;

use App\Models\AnggotaKelas;
use App\Models\Guru;
use App\Models\Hafalan;
use App\Models\Kelas;
use App\Models\Materi;
use App\Models\MateriHafalan;
use App\Models\NilaiHafalan;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class NilaiHafalanTest extends TestCase
{
    use RefreshDatabase;

    private function createGuruContext(string $rombel = 'TK B1'): array
    {
        Role::firstOrCreate(['name' => 'guru', 'guard_name' => 'web']);

        $user = User::factory()->create();
        $user->assignRole('guru');

        $tahunAjaran = TahunAjaran::create([
            'tahun_ajaran' => '2026/2027',
            'semester'     => 'Ganjil',
        ]);

        $guru = Guru::create([
            'user_id'   => $user->id,
            'nama_guru' => 'Ustadzah Ani',
            'jabatan'   => 'Wali Kelas',
            'nip'       => '19900101' . rand(100, 999),
        ]);

        $kelas = Kelas::create([
            'rombel'          => $rombel,
            'wali_kelas_id'   => $guru->id,
            'pendamping_id'   => $guru->id,
            'tahun_ajaran_id' => $tahunAjaran->id,
        ]);

        return [$user, $guru, $kelas, $tahunAjaran];
    }

    private function createAnggota(Kelas $kelas, int $index): AnggotaKelas
    {
        $nis = 'NIS' . str_pad((string) $index, 4, '0', STR_PAD_LEFT);
        DB::table('siswas')->insert([
            'nis'           => $nis,
            'nama_siswa'    => 'Siswa ' . $index,
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir'  => 'Garut',
            'tanggal_lahir' => '2020-01-01',
            'agama'         => 'Islam',
            'nama_ayah'     => 'Ayah',
            'nama_ibu'      => 'Ibu',
            'pekerjaan_ayah'=> 'Swasta',
            'pekerjaan_ibu' => 'IRT',
            'alamat'        => 'Garut',
            'telepon'       => '081234567890',
            'kelas_id'      => $kelas->id,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        return AnggotaKelas::create([
            'nis_id'   => $nis,
            'kelas_id' => $kelas->id,
        ]);
    }

    public function test_bulk_json_payload_saves_more_than_1000_entries_and_supports_update_and_clear(): void
    {
        [$user, $guru, $kelas, $tahunAjaran] = $this->createGuruContext('TK B1');

        $hafalan = Hafalan::create(['capaian_hafalan' => 'Hadits']);
        $materiIds = [];
        for ($m = 1; $m <= 40; $m++) {
            $materi = Materi::create([
                'capaian_hafalan_id' => $hafalan->id,
                'kode'               => 'H-' . $m,
                'nama_materi'        => 'Hadits ' . $m,
                'jenjang'            => 'TK B',
                'tahun_ajaran_id'    => $tahunAjaran->id,
            ]);
            $materiIds[] = $materi->id;
        }

        $anggotaIds = [];
        for ($s = 1; $s <= 30; $s++) {
            $anggotaIds[] = $this->createAnggota($kelas, $s)->id;
        }

        // Legacy duplicate row should also stay synced on update
        NilaiHafalan::create([
            'anggota_kelas_id' => $anggotaIds[0],
            'materi_id'        => $materiIds[0],
            'nilai'            => 'BB',
        ]);
        NilaiHafalan::create([
            'anggota_kelas_id' => $anggotaIds[0],
            'materi_id'        => $materiIds[0],
            'nilai'            => 'MB',
        ]);

        // 30 siswa x 40 materi = 1,200 cells (exceeds default PHP max_input_vars=1000)
        $nilaiMatrix = [];
        foreach ($anggotaIds as $aId) {
            foreach ($materiIds as $mId) {
                $nilaiMatrix[$aId][$mId] = 'BSH';
            }
        }
        $nilaiMatrix[$anggotaIds[0]][$materiIds[0]] = 'BSB';
        $nilaiMatrix[$anggotaIds[29]][$materiIds[39]] = 'MB';

        $response = $this->actingAs($user)->post(route('nilai-hafalan.store'), [
            'kategori'      => 'hadits',
            'guru_id'       => $guru->id,
            'kelas_id'      => $kelas->id,
            'nilai_payload' => json_encode(['nilai' => $nilaiMatrix]),
        ]);

        $response->assertRedirect(route('nilai-hafalan.kategori', ['slug' => 'hadits', 'guru_id' => $guru->id]));
        $response->assertSessionHas('success');

        // 1,200 unique pairs + 1 synced legacy duplicate row
        $this->assertSame(1201, NilaiHafalan::count());
        $this->assertSame(
            ['BSB', 'BSB'],
            NilaiHafalan::where('anggota_kelas_id', $anggotaIds[0])
                ->where('materi_id', $materiIds[0])
                ->pluck('nilai')
                ->all()
        );
        $this->assertDatabaseHas('nilai_hafalans', [
            'anggota_kelas_id' => $anggotaIds[29],
            'materi_id'        => $materiIds[39],
            'nilai'            => 'MB',
        ]);

        // Clearing a saved score removes it cleanly instead of keeping old data
        $nilaiMatrix[$anggotaIds[29]][$materiIds[39]] = '';
        $this->actingAs($user)->post(route('nilai-hafalan.store'), [
            'kategori'      => 'hadits',
            'guru_id'       => $guru->id,
            'kelas_id'      => $kelas->id,
            'nilai_payload' => json_encode(['nilai' => $nilaiMatrix]),
        ])->assertSessionHas('success');

        $this->assertDatabaseMissing('nilai_hafalans', [
            'anggota_kelas_id' => $anggotaIds[29],
            'materi_id'        => $materiIds[39],
        ]);
    }

    public function test_tahsin_saves_with_matching_jenjang_and_ignores_other_categories_in_index(): void
    {
        [$user, $guru, $kelas, $tahunAjaran] = $this->createGuruContext('TK B1');
        $anggota = $this->createAnggota($kelas, 1);

        $haditsCat = Hafalan::create(['capaian_hafalan' => 'Hadits']);
        $tahsinCat = Hafalan::create(['capaian_hafalan' => 'Tahsin']);

        $haditsMateri = Materi::create([
            'capaian_hafalan_id' => $haditsCat->id,
            'kode'               => 'H-1',
            'nama_materi'        => 'Hadits Kebersihan',
            'jenjang'            => 'TK B',
            'tahun_ajaran_id'    => $tahunAjaran->id,
        ]);

        Materi::create([
            'capaian_hafalan_id' => $tahsinCat->id,
            'kode'               => 'T-A',
            'nama_materi'        => 'Tahsin TK A',
            'jenjang'            => 'TK A',
            'tahun_ajaran_id'    => $tahunAjaran->id,
        ]);

        $tahsinTkB = Materi::create([
            'capaian_hafalan_id' => $tahsinCat->id,
            'kode'               => 'T-B',
            'nama_materi'        => 'Tahsin TK B',
            'jenjang'            => 'TK B',
            'tahun_ajaran_id'    => $tahunAjaran->id,
        ]);

        // Existing Hadits score inserted BEFORE Tahsin must not shadow Tahsin display
        NilaiHafalan::create([
            'anggota_kelas_id' => $anggota->id,
            'materi_id'        => $haditsMateri->id,
            'nilai'            => 'BB',
        ]);

        $response = $this->actingAs($user)->post(route('nilai-hafalan.store'), [
            'kategori'      => 'tahsin',
            'guru_id'       => $guru->id,
            'kelas_id'      => $kelas->id,
            'nilai_payload' => json_encode([
                'tahsin_jilid'   => [$anggota->id => 'Jilid 2'],
                'tahsin_halaman' => [$anggota->id => 'Hal 14'],
                'tahsin_nilai'   => [$anggota->id => 'BSB'],
            ]),
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('nilai_hafalans', [
            'anggota_kelas_id' => $anggota->id,
            'materi_id'        => $tahsinTkB->id,
            'jilid'            => 'Jilid 2',
            'halaman'          => 'Hal 14',
            'nilai'            => 'BSB',
        ]);

        $indexResponse = $this->actingAs($user)->get(route('nilai-hafalan.kategori', ['slug' => 'tahsin']));
        $indexResponse->assertOk();
        $indexResponse->assertSee('value="Jilid 2" selected', false);
        $indexResponse->assertSee('value="Hal 14"', false);
        $indexResponse->assertSee('value="BSB" selected', false);
        // Hadits record must remain untouched
        $this->assertDatabaseHas('nilai_hafalans', [
            'anggota_kelas_id' => $anggota->id,
            'materi_id'        => $haditsMateri->id,
            'nilai'            => 'BB',
        ]);
    }

    public function test_index_deduplicates_materi_hafalan_columns_and_rejects_invalid_json_payload(): void
    {
        [$user, $guru, $kelas, $tahunAjaran] = $this->createGuruContext('TK B1');
        $anggota = $this->createAnggota($kelas, 1);

        $hafalan = Hafalan::create(['capaian_hafalan' => 'Hadits']);
        $materi = Materi::create([
            'capaian_hafalan_id' => $hafalan->id,
            'kode'               => 'H-1',
            'nama_materi'        => 'Hadits 1',
            'jenjang'            => 'TK B',
            'tahun_ajaran_id'    => $tahunAjaran->id,
        ]);

        MateriHafalan::create(['kelas_id' => $kelas->id, 'materi_id' => $materi->id]);
        MateriHafalan::create(['kelas_id' => $kelas->id, 'materi_id' => $materi->id]);

        $html = $this->actingAs($user)
            ->get(route('nilai-hafalan.kategori', ['slug' => 'hadits']))
            ->assertOk()
            ->getContent();

        $this->assertSame(1, substr_count($html, 'name="nilai[' . $anggota->id . '][' . $materi->id . ']"'));

        $this->actingAs($user)
            ->post(route('nilai-hafalan.store'), [
                'kategori'      => 'hadits',
                'guru_id'       => $guru->id,
                'kelas_id'      => $kelas->id,
                'nilai_payload' => '{broken-json',
            ])
            ->assertSessionHasErrors('nilai_payload');

        $this->assertSame(Materi::class, (new NilaiHafalan())->materi()->getRelated()::class);
    }
}

