<?php

namespace App\Services;

class NarasiRaportService
{
    public function buatNarasiPerKategori(string $judulKategori, $indikators, $hasilCapaian, string $semester = '1'): string
    {
        $bsb = [];
        $bsh = [];
        $mb  = [];
        $bb  = [];

        foreach ($indikators as $indikator) {
            $item = $hasilCapaian?->first(function ($h) use ($indikator) {
                return $h->indikator_id == $indikator->id;
            });

            $nilai = $item ? strtoupper(trim($item->nilai)) : null;
            $teks = $this->rapikanTeksIndikator($indikator->nama_indikator);

            if ($nilai === 'BSB') {
                $bsb[] = $teks;
            } elseif ($nilai === 'BSH') {
                $bsh[] = $teks;
            } elseif ($nilai === 'MB') {
                $mb[] = $teks;
            } elseif ($nilai === 'BB') {
                $bb[] = $teks;
            }
        }

        $namaKategoriLower = mb_strtolower(trim($judulKategori));

        if (empty($bsb) && empty($bsh) && empty($mb) && empty($bb)) {
            return '<p style="text-align: justify; text-indent: 25px; margin: 0; line-height: 1.55;">Alhamdulillah, pada semester ' . $semester . ' ini Ananda mengikuti kegiatan pembelajaran pada aspek ' . $namaKategoriLower . ' dengan baik sesuai tahapan perkembangannya.</p>';
        }

        $kalimat = [];

        if (!empty($bsb)) {
            $itemPertama = array_shift($bsb);
            $kalimat[] = "Alhamdulillah, pada semester {$semester} ini Ananda menunjukkan capaian yang sangat baik dan konsisten dalam {$itemPertama}.";
        } elseif (!empty($bsh)) {
            $itemPertama = array_shift($bsh);
            $kalimat[] = "Alhamdulillah, pada semester {$semester} ini Ananda sudah dapat {$itemPertama} dengan baik.";
        } elseif (!empty($mb)) {
            $itemPertama = array_shift($mb);
            $kalimat[] = "Alhamdulillah, pada semester {$semester} ini Ananda mulai {$itemPertama} dengan arahan dan bimbingan guru.";
        } else {
            $itemPertama = array_shift($bb);
            $kalimat[] = "Alhamdulillah, pada semester {$semester} ini Ananda mulai dikenalkan dan dibimbing untuk {$itemPertama}.";
        }

        foreach ($bsb as $i => $item) {
            $kalimat[] = ($i % 2 === 0)
                ? "Ananda juga mampu {$item} secara mandiri dan penuh percaya diri."
                : "Dalam kegiatan sehari-hari di sekolah, Ananda menunjukkan antusiasme yang sangat baik dalam {$item}.";
        }

        foreach ($bsh as $i => $item) {
            $polaBsh = [
                "Selain itu, Ananda sudah dapat {$item} sesuai harapan.",
                "Dalam keseharian di kelas, Ananda mampu {$item} dengan tertib.",
                "Ananda juga dapat {$item} saat mengikuti kegiatan bersama teman-teman.",
            ];
            $kalimat[] = $polaBsh[$i % count($polaBsh)];
        }

        foreach ($mb as $i => $item) {
            $polaMb = [
                "Pada beberapa kegiatan, Ananda mulai {$item} ketika guru memberi contoh atau arahan.",
                "Dengan bimbingan guru, Ananda mulai berlatih {$item} secara bertahap.",
                "Ananda juga mulai menunjukkan ketertarikan untuk {$item} saat diingatkan.",
            ];
            $kalimat[] = $polaMb[$i % count($polaMb)];
        }

        foreach ($bb as $i => $item) {
            $polaBb = [
                "Sementara itu, Ananda masih memerlukan bantuan dan stimulasi untuk {$item}.",
                "Melalui pendampingan rutin, Ananda terus berlatih {$item} secara perlahan.",
            ];
            $kalimat[] = $polaBb[$i % count($polaBb)];
        }

        return $this->susunParagrafHtml($kalimat);
    }

    /**
     * Generate narasi khusus indikator SKL (kode SKL-AG, SKL-JD, SKL-ST)
     * yang dibagi menjadi 3 elemen dengan penilaian T (Tampak) dan TT (Tidak Tampak).
     */
    public function buatNarasiSkl($indikators, $hasilCapaian, string $semester = '1'): array
    {
        $kelompok = [
            'Nilai Agama dan Budi Pekerti' => ['T' => [], 'TT' => []],
            'Jati Diri' => ['T' => [], 'TT' => []],
            'Dasar-dasar Literasi dan STEM' => ['T' => [], 'TT' => []],
        ];

        foreach ($indikators as $indikator) {
            $kode = strtoupper(trim($indikator->kode ?? ''));
            if (!preg_match('/^SKL[-.]/', $kode)) {
                continue;
            }

            $item = $hasilCapaian?->first(function ($h) use ($indikator) {
                return $h->indikator_id == $indikator->id;
            });

            $nilai = $item ? strtoupper(trim($item->nilai)) : null;
            $teks  = $this->rapikanTeksIndikator($indikator->nama_indikator ?? '');

            if (!in_array($nilai, ['T', 'TT']) || $teks === '') {
                continue;
            }

            if (preg_match('/^SKL[-.]AG/', $kode)) {
                $kelompok['Nilai Agama dan Budi Pekerti'][$nilai][] = $teks;
            } elseif (preg_match('/^SKL[-.]JD/', $kode)) {
                $kelompok['Jati Diri'][$nilai][] = $teks;
            } elseif (preg_match('/^SKL[-.]ST/', $kode)) {
                $kelompok['Dasar-dasar Literasi dan STEM'][$nilai][] = $teks;
            }
        }

        $hasilNarasi = [];

        foreach ($kelompok as $judulElemen => $dataNilai) {
            $t  = $dataNilai['T'];
            $tt = $dataNilai['TT'];
            $namaElemenLower = mb_strtolower($judulElemen);

            if (empty($t) && empty($tt)) {
                $hasilNarasi[$judulElemen] = '<p style="text-align: justify; text-indent: 25px; margin: 0; line-height: 1.55;">Alhamdulillah, pada semester ' . $semester . ' ini Ananda mengikuti kegiatan pembelajaran pada elemen ' . $namaElemenLower . ' dengan baik sesuai tahapan perkembangannya.</p>';
                continue;
            }

            $kalimat = [];

            if (!empty($t)) {
                $itemPertama = array_shift($t);
                $kalimat[] = "Alhamdulillah, pada semester {$semester} ini capaian Ananda sudah tampak dalam {$itemPertama}.";
            } else {
                $itemPertama = array_shift($tt);
                $kalimat[] = "Alhamdulillah, pada semester {$semester} ini Ananda mulai dibimbing dan distimulasi dalam {$itemPertama}.";
            }

            foreach ($t as $i => $item) {
                $polaT = [
                    "Selain itu, Ananda juga tampak mampu {$item} dengan baik.",
                    "Dalam kegiatan sehari-hari di sekolah, Ananda sudah tampak terbiasa dalam {$item}.",
                    "Ananda pun menunjukkan perkembangan yang positif dengan tampak mampu {$item}.",
                ];
                $kalimat[] = $polaT[$i % count($polaT)];
            }

            foreach ($tt as $i => $item) {
                $polaTt = [
                    "Sementara itu, Ananda masih perlu bimbingan dan stimulasi lebih lanjut dalam {$item}.",
                    "Melalui pendampingan guru dan orang tua, Ananda terus berlatih dalam {$item}.",
                    "Pada beberapa kegiatan, Ananda masih memerlukan arahan untuk {$item}.",
                ];
                $kalimat[] = $polaTt[$i % count($polaTt)];
            }

            $hasilNarasi[$judulElemen] = $this->susunParagrafHtml($kalimat);
        }

        return $hasilNarasi;
    }

    private function susunParagrafHtml(array $kalimat): string
    {
        $totalKalimat = count($kalimat);
        if ($totalKalimat <= 4) {
            $chunks = [$kalimat];
        } elseif ($totalKalimat <= 8) {
            $chunks = array_chunk($kalimat, (int) ceil($totalKalimat / 2));
        } else {
            $chunks = array_chunk($kalimat, (int) ceil($totalKalimat / 3));
        }

        $htmlParagraf = [];
        $jumlahChunk = count($chunks);

        foreach ($chunks as $idx => $bagian) {
            $marginBottom = ($idx < $jumlahChunk - 1) ? '8px' : '0';
            $teksParagraf = implode(' ', $bagian);
            $htmlParagraf[] = '<p style="text-align: justify; text-indent: 25px; margin: 0 0 ' . $marginBottom . ' 0; line-height: 1.55;">' . $teksParagraf . '</p>';
        }

        return implode('', $htmlParagraf);
    }

    private function rapikanTeksIndikator(string $teks): string
    {
        $teks = trim($teks, " \t\n\r\0\x0B.");
        if ($teks === '') {
            return '';
        }

        $awalanDihapus = ['Anak mampu', 'Anak dapat', 'Anak', 'Peserta didik mampu', 'Peserta didik'];
        foreach ($awalanDihapus as $awalan) {
            if (stripos($teks, $awalan) === 0) {
                $teks = trim(mb_substr($teks, mb_strlen($awalan)));
                break;
            }
        }

        $kataPertama = explode(' ', $teks)[0] ?? '';
        if (mb_strtoupper($kataPertama) !== $kataPertama && !in_array($kataPertama, ['Allah', 'Asmaul', 'Islam', 'Indonesia', 'Hari'])) {
            $teks = mb_strtolower(mb_substr($teks, 0, 1)) . mb_substr($teks, 1);
        }

        $kataPertama = explode(' ', $teks)[0];
        if (mb_strtoupper($kataPertama) !== $kataPertama && !in_array($kataPertama, ['Allah', 'Asmaul', 'Islam', 'Indonesia', 'Hari'])) {
            $teks = mb_strtolower(mb_substr($teks, 0, 1)) . mb_substr($teks, 1);
        }

        

        return $teks;
    }

    public function buatNarasiSikapMulia($sikapMulias, $nilaiSikapMulia): string
    {
        $tercentang = [];

        foreach ($sikapMulias as $sikapMulia) {
            $item = $nilaiSikapMulia?->first(function ($ns) use ($sikapMulia) {
                return $ns->sikap_mulia_id == $sikapMulia->id;
            });

            if ($item && (bool) $item->nilai) {
                $namaSikap = $sikapMulia->sikap->nama_sikap
                    ?? $sikapMulia->sikap->sikap
                    ?? $sikapMulia->sikap_id
                    ?? '';

                $namaSikapLower = mb_strtolower(trim($namaSikap));
                $indikator = $this->rapikanTeksIndikator($sikapMulia->indikator_sikap ?? '');

                if ($indikator !== '') {
                    $tercentang[] = [
                        'nama'      => $namaSikapLower,
                        'indikator' => $indikator,
                    ];
                }
            }
        }

        if (empty($tercentang)) {
            return '<p style="text-align: justify; text-indent: 25px; margin: 0; line-height: 1.55;">Alhamdulillah, dalam kegiatan sehari-hari di sekolah Ananda terus dibimbing dan dibiasakan untuk menerapkan 20 sikap mulia dalam beribadah, belajar, maupun berinteraksi dengan guru dan teman-teman.</p>';
        }

        $kalimat = [];

        foreach ($tercentang as $index => $data) {
            $nama = $data['nama'];
            $indikator = $data['indikator'];

            if ($index === 0) {
                $kalimat[] = "Alhamdulillah, Ananda menunjukkan sikap {$nama} dengan {$indikator}.";
            } elseif ($index === 1) {
                $kalimat[] = "Sikap {$nama} juga terlihat saat Ananda {$indikator}.";
            } elseif ($index === 2) {
                $kalimat[] = "Selain itu, sikap {$nama} Ananda tampak ketika {$indikator}.";
            } else {
                $pola = [
                    "Dalam kegiatan sehari-hari, Ananda juga membiasakan sikap {$nama} dengan {$indikator}.",
                    "Ananda pun menunjukkan sikap {$nama} saat {$indikator}.",
                    "Sikap {$nama} turut tercermin ketika Ananda {$indikator}.",
                ];
                $kalimat[] = $pola[$index % count($pola)];
            }
        }

        $total = count($kalimat);
        $chunks = ($total <= 2)
            ? [$kalimat]
            : array_chunk($kalimat, (int) ceil($total / 2));

        $html = [];
        $jumlahChunk = count($chunks);

        foreach ($chunks as $idx => $bagian) {
            $marginBottom = ($idx < $jumlahChunk - 1) ? '8px' : '0';
            $html[] = '<p style="text-align: justify; text-indent: 25px; margin: 0 0 ' . $marginBottom . ' 0; line-height: 1.55;">' . implode(' ', $bagian) . '</p>';
        }

        return implode('', $html);
    }
    
    
}