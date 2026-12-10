<?php

namespace Tests\Feature;

use App\Http\Requests\NilaiHafalanUpdateRequest;
use App\Models\Materi;
use App\Models\NilaiHafalan;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class NilaiHafalanTest extends TestCase
{
    public function test_nilai_hafalan_update_request_expands_large_json_payload_and_validates(): void
    {
        $nilaiMatrix = [];
        for ($s = 1; $s <= 30; $s++) {
            for ($m = 1; $m <= 40; $m++) {
                $nilaiMatrix[$s][$m] = ($s === 30 && $m === 40) ? 'MB' : 'BSH';
            }
        }
        $nilaiMatrix[1][1] = '';

        $request = NilaiHafalanUpdateRequest::create('/guru/nilai-hafalan', 'POST', [
            'kategori'      => 'hadits',
            'nilai_payload' => json_encode(['nilai' => $nilaiMatrix]),
        ]);

        $method = new \ReflectionMethod($request, 'prepareForValidation');
        $method->setAccessible(true);
        $method->invoke($request);

        $rules = array_diff_key($request->rules(), ['guru_id' => true, 'kelas_id' => true]);
        $validator = Validator::make($request->all(), $rules);

        $this->assertFalse($validator->fails());
        $validated = $validator->validated();
        $this->assertCount(30, $validated['nilai']);
        $this->assertSame('MB', $validated['nilai'][30][40]);
        $this->assertSame('', $validated['nilai'][1][1]);
    }

    public function test_nilai_hafalan_update_request_validates_tahsin_fields_and_rejects_broken_json(): void
    {
        $request = NilaiHafalanUpdateRequest::create('/guru/nilai-hafalan', 'POST', [
            'kategori'      => 'tahsin',
            'nilai_payload' => json_encode([
                'tahsin_jilid'   => [10 => 'Jilid 2'],
                'tahsin_halaman' => [10 => 'Hal 14'],
                'tahsin_nilai'   => [10 => 'BSB'],
            ]),
        ]);

        $method = new \ReflectionMethod($request, 'prepareForValidation');
        $method->setAccessible(true);
        $method->invoke($request);

        $rules = array_diff_key($request->rules(), ['guru_id' => true, 'kelas_id' => true]);
        $validator = Validator::make($request->all(), $rules);

        $this->assertFalse($validator->fails());
        $this->assertSame('Jilid 2', $validator->validated()['tahsin_jilid'][10]);
        $this->assertSame('Hal 14', $validator->validated()['tahsin_halaman'][10]);
        $this->assertSame('BSB', $validator->validated()['tahsin_nilai'][10]);

        $brokenValidator = Validator::make([
            'kategori'      => 'hadits',
            'nilai_payload' => '{broken-json',
        ], $rules);

        $this->assertTrue($brokenValidator->fails());
        $this->assertTrue($brokenValidator->errors()->has('nilai_payload'));
    }

    public function test_nilai_hafalan_view_renders_json_serializer_validation_errors_and_scoped_tahsin(): void
    {
        $errors = new ViewErrorBag();
        $errors->put('default', new MessageBag(['nilai_payload' => ['Payload tidak valid.']]));

        $anggotaTahsin = new Collection([
            (object) [
                'id'           => 5,
                'siswa'        => (object) ['nama_siswa' => 'Ahmad'],
                'nilaiHafalan' => new Collection([
                    // Non-tahsin record must be ignored when tahsinMateriIds does not include 99
                    (object) ['id' => 1, 'materi_id' => 99, 'jilid' => null, 'halaman' => null, 'nilai' => 'BB'],
                    (object) ['id' => 2, 'materi_id' => 12, 'jilid' => 'Jilid 3', 'halaman' => 'Hal 8', 'nilai' => 'BSB'],
                ]),
            ],
        ]);

        $tahsinHtml = view('nilai_hafalans.index', [
            'anggotaKelas'    => $anggotaTahsin,
            'kelas'           => (object) ['id' => 7],
            'guruId'          => 3,
            'masterHafalan'   => collect(),
            'namaKategori'    => 'Tahsin',
            'kategori'        => 'tahsin',
            'tahsinMateriIds' => [12],
            'errors'          => $errors,
        ])->render();

        $this->assertStringContainsString('id="form-nilai-hafalan"', $tahsinHtml);
        $this->assertStringContainsString('id="nilai-payload"', $tahsinHtml);
        $this->assertStringContainsString('Payload tidak valid.', $tahsinHtml);
        $this->assertStringContainsString('value="Jilid 3" selected', $tahsinHtml);
        $this->assertStringContainsString('value="Hal 8"', $tahsinHtml);
        $this->assertStringContainsString('value="BSB" selected', $tahsinHtml);

        $this->assertSame(Materi::class, (new NilaiHafalan())->materi()->getRelated()::class);
    }
}
