<?php

namespace Tests\Feature;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;
use Tests\TestCase;

class RapotPdfViewTest extends TestCase
{
    public function test_rapot_pdf_view_renders_arabic_hadits_and_doa_without_error(): void
    {
        $siswa = (object) [
            'nama_siswa' => 'Ahmad',
            'nis' => '12345',
            'nisn' => '0012345678',
            'jk' => 'L',
            'tempat_lahir' => 'Garut',
            'tanggal_lahir' => '2020-01-15',
            'agama' => 'Islam',
            'anak_ke_formatted' => '1 (Satu)',
            'nama_ayah' => 'Budi',
            'nama_ibu' => 'Siti',
            'pekerjaan_ayah' => 'Wiraswasta',
            'pekerjaan_ibu' => 'Ibu Rumah Tangga',
            'alamat_ortu' => 'Garut',
            'no_hp' => '081234567890',
        ];

        $anggotaKelas = (object) [
            'siswa' => $siswa,
            'kelas' => (object) [
                'rombel' => 'TK B1',
                'waliKelas' => (object) [
                    'nama_guru' => 'Ustadzah Ani',
                    'nip' => '123456',
                ],
            ],
            'hasilCapaian' => collect([
                (object) ['indikator_id' => 1, 'nilai' => 'BSB'],
                (object) ['indikator_id' => 2, 'nilai' => 'BSH'],
                (object) ['indikator_id' => 3, 'nilai' => 'MB'],
            ]),
            'nilaiHafalan' => collect([
                (object) ['materi_id' => 1, 'nilai' => 'BSB', 'jilid' => null, 'halaman' => null],
                (object) ['materi_id' => 2, 'nilai' => 'BSH', 'jilid' => null, 'halaman' => null],
                (object) ['materi_id' => 3, 'nilai' => 'MB', 'jilid' => 'Jilid 2', 'halaman' => 'Hal 10'],
            ]),
            'nilaiSikapMulia' => collect([
                (object) ['sikap_mulia_id' => 1, 'nilai' => true],
            ]),
            'kebersihanSiswa' => null,
            'kesehatanSiswa' => null,
            'kesehatanMata' => null,
            'kesehatanTelinga' => null,
            'kesehatanGigi' => null,
            'kesehatanMulut' => null,
            'kondisiTubuh' => null,
            'kehadiran' => null,
            'catatan' => null,
            'catatanSikap' => null,
        ];

        $daftarHafalan = [
            'A. Hadits' => new Collection([
                (object) [
                    'id' => 1,
                    'nama_materi' => "Hadits Menuntut Ilmu\nطَلَبُ الْعِلْمِ فَرِيضَةٌ عَلَى كُلِّ مُسْلِمٍ\nArtinya: Menuntut ilmu wajib bagi setiap muslim",
                ],
                (object) [
                    'id' => 4,
                    'nama_materi' => "Hadits Panjang\nمَنْ سَلَكَ طَرِيقًا يَلْتَمِسُ فِيهِ عِلْمًا سَهَّلَ اللَّهُ لَهُ بِهِ طَرِيقًا إِلَى الْجَنَّةِ\nArtinya: Barangsiapa menempuh jalan untuk mencari ilmu...",
                ],
                (object) [
                    'id' => 5,
                    'nama_materi' => null,
                ],
            ]),
            'B. Doa Harian' => new Collection([
                (object) [
                    'id' => 2,
                    'nama_materi' => "Doa Sebelum Makan\nاَللّٰهُمَّ بَارِكْ لَنَا فِيْمَا رَزَقْتَنَا وَقِنَا عَذَابَ النَّارِ",
                ],
            ]),
            'C. Tahsin' => new Collection([
                (object) [
                    'id' => 3,
                    'nama_materi' => 'Iqro',
                ],
            ]),
        ];

        $daftarCapaian = [
            [
                'is_split' => false,
                'judul_utama' => 'A. BERIMAN DAN BERTAQWA',
                'indikators' => new Collection([
                    (object) ['id' => 1, 'nama_indikator' => 'Anak mampu mengenal perilaku baik sesuai ajaran agama dalam kehidupan sehari-hari.'],
                ]),
            ],
            [
                'is_split' => true,
                'judul_utama' => 'B. Cerdas, Bernalar Kritis dan Digital',
                'sub_grup' => [
                    'Cerdas' => new Collection([
                        (object) ['id' => 2, 'nama_indikator' => 'Anak mampu memecahkan masalah sederhana secara mandiri.'],
                    ]),
                    'Bernalar Kritis dan Digital' => new Collection([
                        (object) ['id' => 3, 'nama_indikator' => 'Anak mampu menyampaikan pendapat dengan jelas.'],
                    ]),
                ],
            ],
        ];

        $sikapMulias = new Collection([
            (object) [
                'id' => 1,
                'sikap_id' => 1,
                'sikap' => (object) ['nama_sikap' => 'Jujur'],
                'indikator_sikap' => 'Berkata sesuai kenyataan dan berani mengakui kesalahan.',
            ],
        ]);

        $viewData = [
            'sekolah' => (object) [
                'nama_sekolah' => 'TK Islam Plus Prima Insani',
                'npsn' => '12345678',
                'alamat' => 'Jl. Contoh No. 1',
                'kode_pos' => '44112',
                'telepon' => '0262123456',
                'desa' => 'Sukagalih',
                'kecamatan' => 'Tarogong Kidul',
                'kabupaten' => 'Garut',
                'provinsi' => 'Jawa Barat',
            ],
            'karakters' => collect(),
            'kehadirans' => collect(),
            'kriterias' => collect(),
            'anggotaKelas' => $anggotaKelas,
            'siswa' => $siswa,
            'jenjangTujuan' => 'TK B',
            'usia' => '5-6',
            'daftarCapaian' => $daftarCapaian,
            'narasiCapaian' => [],
            'daftarHafalan' => $daftarHafalan,
            'sikapMulias' => $sikapMulias,
            'narasiSikapMulia' => '<p>Baik</p>',
            'tahunAjaranAktif' => (object) [
                'tahun_ajaran' => '2026/2027',
                'semester' => 'Ganjil',
                'titimangsa' => '2026-12-18',
                'kepala_sekolah' => 'Kepala Sekolah',
                'nuptk' => '987654321',
            ],
        ];

        $html = view('pdf.rapot', $viewData)->render();
        $arabicService = app(\App\Services\ArabicGlyphService::class);
        $expectedHaditsGlyphs = e($arabicService->utf8Glyphs('طَلَبُ الْعِلْمِ فَرِيضَةٌ عَلَى كُلِّ مُسْلِمٍ', 50));
        $expectedDoaHtml = $arabicService->formatInlineArabic("Doa Sebelum Makan\nاَللّٰهُمَّ بَارِكْ لَنَا فِيْمَا رَزَقْتَنَا وَقِنَا عَذَابَ النَّارِ", 50);

        $this->assertStringContainsString('<div class="arabic-hadits">', $html);
        $this->assertStringContainsString('<span style="font-family: \'Amiri\'', $html);
        $this->assertStringContainsString($expectedHaditsGlyphs, $html);
        $this->assertStringContainsString($expectedDoaHtml, $html);
        $this->assertStringContainsString('<br>', $html);
        $this->assertStringContainsString('Menuntut ilmu wajib bagi setiap muslim', $html);
        $this->assertStringContainsString('logo_tk.png', $html);
        $this->assertStringContainsString('footer.png', $html);
        $this->assertStringContainsString('Nama Peserta Didik', $html);
        $this->assertStringContainsString('class="table-rapot"', $html);
        $this->assertStringContainsString('class="col-justify"', $html);
        $this->assertStringContainsString('class="thead-sub"', $html);
        $this->assertStringContainsString('class="keep-together"', $html);
        $this->assertStringNotContainsString('rowspan="2"', $html);

        $pdf = Pdf::loadHTML($html)
            ->setPaper('A4', 'portrait')
            ->setOption([
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
                'chroot' => public_path(),
            ]);

        $output = $pdf->output();
        $this->assertStringStartsWith('%PDF-', $output);
    }
}

