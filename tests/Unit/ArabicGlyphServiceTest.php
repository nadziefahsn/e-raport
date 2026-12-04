<?php

namespace Tests\Unit;

use App\Services\ArabicGlyphService;
use PHPUnit\Framework\TestCase;

class ArabicGlyphServiceTest extends TestCase
{
    private ArabicGlyphService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ArabicGlyphService();
    }

    public function test_shadda_with_haraka_before_space_or_punctuation_does_not_fail(): void
    {
        $inputs = [
            'كُلِّ مُسْلِمٍ',
            'طَلَبُ الْعِلْمِ فَرِيضَةٌ عَلَى كُلِّ مُسْلِمٍ',
            'الْحَمْدُ لِلَّهِ رَبِّ الْعَالَمِينَ',
            'اَللّٰهُمَّ بَارِكْ لَنَا فِيْمَا رَزَقْتَنَا',
            'إِنَّ اللَّهَ',
            'مِنْ شَرِّ مَا خَلَقَ',
            'كُلِّ.',
            'كُلِّ)',
            'ّ',
            ' ّ',
            'ّ ',
        ];

        foreach ($inputs as $input) {
            $result = $this->service->utf8Glyphs($input);
            $this->assertNotSame('', $result);
            $this->assertTrue(mb_check_encoding($result, 'UTF-8'));
        }
    }

    public function test_lam_alef_with_harakat_does_not_duplicate_alef(): void
    {
        $result = $this->service->utf8Glyphs('لَا إِلَٰهَ إِلَّا اللَّهُ', 100);

        // Standalone medial/final alef (U+FE8E) should not appear alongside Lam-Alef ligatures (U+FEFB / U+FEFC).
        $this->assertStringNotContainsString("\u{FE8E}", $result);
        $this->assertStringContainsString("\u{FEFB}", $result);
    }

    public function test_dagger_alif_does_not_break_letter_joining(): void
    {
        $result = $this->service->utf8Glyphs('اَللّٰهُ', 100);

        // Medial Lam (U+FEE0) and Final Heh (U+FEEA) should remain connected across U+0670.
        $this->assertStringContainsString("\u{FEE0}", $result);
        $this->assertStringContainsString("\u{FEEA}", $result);
    }

    public function test_alif_wasla_and_edge_cases(): void
    {
        $this->assertSame('', $this->service->utf8Glyphs(''));
        $this->assertSame('abc<', $this->service->utf8Glyphs('abc<'));

        $uthmani = $this->service->utf8Glyphs('بِسْمِ ٱللَّهِ ٱلرَّحْمَٰنِ ٱلرَّحِيمِ', 100);
        $this->assertTrue(mb_check_encoding($uthmani, 'UTF-8'));
        $this->assertNotSame('', $uthmani);
    }

    public function test_line_wrapping_counts_visible_characters_only(): void
    {
        // 39 visible chars + spaces, 68 codepoints total with harakat -> should fit on 1 line for maxChars=50.
        $medium = 'الْحَمْدُ لِلَّهِ الَّذِي أَحْيَانَا بَعْدَ مَا أَمَاتَنَا وَإِلَيْهِ النُّشُورُ';
        $this->assertStringNotContainsString("\n", $this->service->utf8Glyphs($medium, 50));

        // > 50 visible characters -> should wrap cleanly on word boundary.
        $long = 'مَنْ سَلَكَ طَرِيقًا يَلْتَمِسُ فِيهِ عِلْمًا سَهَّلَ اللَّهُ لَهُ بِهِ طَرِيقًا إِلَى الْجَنَّةِ';
        $wrapped = $this->service->utf8Glyphs($long, 50);
        $this->assertStringContainsString("\n", $wrapped);
    }

    public function test_format_inline_arabic_escapes_html_and_styles_arabic_runs(): void
    {
        $input = "Doa Sebelum Makan <script>\nاَللّٰهُمَّ بَارِكْ لَنَا";
        $formatted = $this->service->formatInlineArabic($input, 50);

        $this->assertStringContainsString('&lt;script&gt;', $formatted);
        $this->assertStringNotContainsString('<script>', $formatted);
        $this->assertStringContainsString('<br>', $formatted);
        $this->assertStringContainsString("font-family: 'Amiri'", $formatted);
    }
}

