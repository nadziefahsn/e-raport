<?php

namespace App\Services;

class NarasiRaportService
{

    public function buatNarasiPerKategori(string $judulKategori, $indikators, $hasilCapaian): string
    {
        $namaKategoriBersih = preg_replace('/^[A-Z]\.\s*/i', '', $judulKategori);
        $namaKategoriLower = mb_strtolower($namaKategoriBersih);

        $kelompok = [
            'BSB' => [],
            'BSH' => [],
            'T'   => [],
            'MB'  => [],
            'BB'  => [],
            'TT'  => [],
        ];

        foreach ($indikators as $indikator) {
            $item = $hasilCapaian?->firstWhere('indikator_id', $indikator->id);
            $nilai = $item ? strtoupper(trim($item->nilai)) : null;

            if ($nilai && isset($kelompok[$nilai])) {
                $teks = lcfirst(trim($indikator->nama_indikator));
                $kelompok[$nilai][] = $teks;
            }
        }

        $sudahMampu = array_merge($kelompok['BSB'], $kelompok['BSH'], $kelompok['T']);
        $mulaiBerkembang = array_merge($kelompok['MB'], $kelompok['BB'], $kelompok['TT']);

        if (empty($sudahMampu) && empty($mulaiBerkembang)) {
            return '<p style="text-align: justify; text-indent: 25px; margin: 0; line-height: 1.5;">Ananda mengikuti kegiatan pembelajaran pada aspek ' . $namaKategoriLower . ' sesuai dengan tahapan perkembangannya.</p>';
        }

        $paragraf1 = [];
        $paragraf2 = [];

        if (count($sudahMampu) >= count($mulaiBerkembang)) {
            $paragraf1[] = "Ananda menunjukkan perkembangan yang baik dalam {$namaKategoriLower}.";
        } else {
            $paragraf1[] = "Ananda menunjukkan perkembangan yang mulai berkembang dalam {$namaKategoriLower}.";
        }

        if (!empty($kelompok['BSB'])) {
            $list = $this->gabungKalimat($kelompok['BSB']);
            $paragraf1[] = "Ananda sangat mahir dan konsisten dalam {$list} secara mandiri.";
        }

        $listBaik = array_merge($kelompok['BSH'], $kelompok['T']);
        if (!empty($listBaik)) {
            $chunks = array_chunk($listBaik, 4);
            foreach ($chunks as $idx => $chunk) {
                $list = $this->gabungKalimat($chunk);
                if ($idx === 0) {
                    $paragraf1[] = "Ananda mampu {$list} dengan baik.";
                } elseif ($idx === 1) {
                    $paragraf1[] = "Dalam kegiatan sehari-hari, Ananda juga sudah terbiasa {$list}.";
                } else {
                    $paragraf2[] = "Selain itu, Ananda mampu {$list} bersama guru maupun teman-temannya.";
                }
            }
        }

        if (!empty($mulaiBerkembang)) {
            $list = $this->gabungKalimat($mulaiBerkembang);
            $paragraf2[] = "Pada beberapa kegiatan, Ananda mulai belajar {$list} dengan bimbingan, pengingat, dan motivasi dari guru.";
        }

        $paragraf2[] = "Perkembangan ini diharapkan terus meningkat sehingga Ananda tumbuh menjadi pribadi yang percaya diri, mandiri, dan berakhlak mulia sesuai tahap perkembangannya.";

        $hasil = '<p style="text-align: justify; text-indent: 25px; margin: 0 0 8px 0; line-height: 1.5;">' . implode(' ', $paragraf1) . '</p>';
        
        if (!empty($paragraf2)) {
            $hasil .= '<p style="text-align: justify; text-indent: 25px; margin: 0; line-height: 1.5;">' . implode(' ', $paragraf2) . '</p>';
        }

        return $hasil;
    }

    private function gabungKalimat(array $items): string
    {
        if (count($items) === 1) {
            return $items[0];
        }
        $terakhir = array_pop($items);
        return implode(', ', $items) . ', serta ' . $terakhir;
    }
}