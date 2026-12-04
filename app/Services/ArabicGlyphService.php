<?php

namespace App\Services;

use ArPHP\I18N\Arabic;
use ReflectionClass;

class ArabicGlyphService
{
    /**
     * Standard Arabic diacritics (harakat) handled for shadda ligatures and skipping during joining.
     */
    private const HARAKAT = 'ًٌٍَُِّْ';

    /**
     * Additional combining marks (such as superscript alef / Quranic marks) that do not break letter joining.
     */
    private const EXTRA_COMBINING_MARKS = [
        "\u{0670}", // Arabic Letter Superscript Alef (Dagger Alef)
        "\u{0653}", // Arabic Maddah Above
        "\u{0654}", // Arabic Hamza Above
        "\u{0655}", // Arabic Hamza Below
        "\u{0656}", // Arabic Subscript Alef
        "\u{0657}", // Arabic Inverted Damma
        "\u{0658}", // Arabic Mark Noon Ghunna
        "\u{06E1}", // Arabic Small High Dotless Head of Khah (Uthmani Sukun)
    ];

    private const NUMERAL_ARABIC = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    private const NUMERAL_HINDU = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];

    /**
     * @var array<string, array<int|string, string|bool>>|null
     */
    private ?array $glyphs = null;

    /**
     * Convert UTF-8 Arabic text into presentation-form glyphs ordered visually (RTL) for PDF engines like DomPDF.
     */
    public function utf8Glyphs(string $text, int $maxChars = 55, bool $hindo = true, bool $forceRtl = false): string
    {
        if ($text === '') {
            return '';
        }

        // Normalize shadda + haraka order so ar-php ligatures match consistently.
        $pairs = [];
        foreach (['َ', 'ً', 'ُ', 'ٌ', 'ِ', 'ٍ'] as $haraka) {
            $pairs["ّ{$haraka}"] = "{$haraka}ّ";
        }
        $text = strtr($text, $pairs);

        $lines = [];
        $userLines = explode("\n", str_replace(["\r\n", "\r"], "\n", $text));

        foreach ($userLines as $line) {
            foreach ($this->wrapVisibleLine($line, $maxChars) as $wrappedLine) {
                $lines[] = $wrappedLine;
            }
        }

        $outLines = [];
        $hasArabic = false;

        foreach ($lines as $str) {
            $p = $this->identifyArabicFragments($str);

            if (count($p) > 0) {
                $hasArabic = true;
                $rtl = $forceRtl || $p[0] === 0;
                $block = [];

                if ($p[0] !== 0) {
                    $block[] = substr($str, 0, $p[0]);
                }

                $max = count($p);

                if ($rtl) {
                    for ($i = 0; $i < $max; $i += 2) {
                        $p[$i] = strlen(preg_replace('/\)\s*$/', '', substr($str, 0, $p[$i])));
                    }
                }

                for ($i = 0; $i < $max; $i += 2) {
                    $block[] = $this->preConvertFragment(substr($str, $p[$i], $p[$i + 1] - $p[$i]));

                    if ($i + 2 < $max) {
                        $block[] = substr($str, $p[$i + 1], $p[$i + 2] - $p[$i + 1]);
                    } elseif ($p[$i + 1] !== strlen($str)) {
                        $block[] = substr($str, $p[$i + 1]);
                    }
                }

                if ($rtl) {
                    $block = array_reverse($block);
                }

                $str = implode('', $block);
            }

            $outLines[] = $str;
        }

        $output = implode("\n", $outLines);

        if ($hindo && $hasArabic) {
            $output = strtr($output, array_combine(self::NUMERAL_ARABIC, self::NUMERAL_HINDU));
        }

        return $output;
    }

    /**
     * Escape plain text, preserve line breaks, and wrap inline Arabic spans with Amiri font styling.
     */
    public function formatInlineArabic(string $text, int $maxChars = 50): string
    {
        $escaped = nl2br(e(str_replace(["\r\n", "\r"], "\n", trim($text))), false);

        $formatted = preg_replace_callback(
            '/([\x{0600}-\x{06FF}\x{0750}-\x{077F}\x{08A0}-\x{08FF}\x{FB50}-\x{FDFF}\x{FE70}-\x{FEFF}]+(?:[ \t]+[\x{0600}-\x{06FF}\x{0750}-\x{077F}\x{08A0}-\x{08FF}\x{FB50}-\x{FDFF}\x{FE70}-\x{FEFF}]+)*)/u',
            function (array $matches) use ($maxChars): string {
                $shaped = nl2br(e($this->utf8Glyphs($matches[1], $maxChars)), false);

                return '<span style="font-family: \'Amiri\', \'DejaVu Sans\', sans-serif; font-weight: bold; font-style: normal; font-size: 13pt;">' . $shaped . '</span>';
            },
            $escaped
        );

        return $formatted ?? $escaped;
    }

    /**
     * Wrap a single line at word boundaries counting only visible (non-combining) characters.
     *
     * @return array<int, string>
     */
    private function wrapVisibleLine(string $line, int $maxVisibleChars): array
    {
        if ($maxVisibleChars <= 0) {
            return [$line];
        }

        $wrapped = [];

        while ($this->visibleLength($line) > $maxVisibleChars) {
            $splitIndex = $this->findWrapPosition($line, $maxVisibleChars);
            $wrapped[] = rtrim(mb_substr($line, 0, $splitIndex));
            $line = ltrim(mb_substr($line, $splitIndex));
        }

        $wrapped[] = $line;

        return $wrapped;
    }

    private function visibleLength(string $text): int
    {
        $len = mb_strlen($text);
        $visible = 0;

        for ($i = 0; $i < $len; $i++) {
            $ch = mb_substr($text, $i, 1);
            if (!$this->isCombiningMark($ch)) {
                $visible++;
            }
        }

        return $visible;
    }

    private function findWrapPosition(string $line, int $maxVisibleChars): int
    {
        $len = mb_strlen($line);
        $visible = 0;
        $lastSpace = null;
        $limitIndex = $len;

        for ($i = 0; $i < $len; $i++) {
            $ch = mb_substr($line, $i, 1);

            if ($ch === ' ') {
                $lastSpace = $i;
            }

            if (!$this->isCombiningMark($ch)) {
                $visible++;
                if ($visible > $maxVisibleChars) {
                    $limitIndex = $i;
                    break;
                }
            }
        }

        if ($lastSpace !== null && $lastSpace > 0) {
            return $lastSpace;
        }

        // Fallback if a single word has no spaces: advance at least past any trailing combining marks.
        while ($limitIndex < $len && $this->isCombiningMark(mb_substr($line, $limitIndex, 1))) {
            $limitIndex++;
        }

        return max(1, $limitIndex);
    }

    /**
     * Convert an Arabic fragment into visually reversed UTF-8 presentation-form characters.
     */
    private function preConvertFragment(string $str): string
    {
        $this->initGlyphs();

        $chars = [];
        $len = mb_strlen($str);
        for ($i = 0; $i < $len; $i++) {
            $chars[] = mb_substr($str, $i, 1);
        }

        $max = count($chars);
        $output = '';
        $number = '';
        $nextBaseChar = null;

        $openRange = ')]>}';
        $closeRange = '([<{';

        for ($i = $max - 1; $i >= 0; $i--) {
            $crntChar = $chars[$i];
            $form = 0;

            $prevBaseChar = $this->findPreviousBaseChar($chars, $i);

            if ($this->isDigit($crntChar)) {
                $number = $crntChar . $number;
                continue;
            } elseif ($number !== '') {
                $output .= $number;
                $number = '';
            }

            $bracketPos = mb_strpos($openRange . $closeRange, $crntChar);
            if ($bracketPos !== false) {
                $output .= ($closeRange . $openRange)[$bracketPos];
                $nextBaseChar = $crntChar;
                continue;
            }

            if (ord($crntChar) < 128) {
                $output .= $crntChar;
                $nextBaseChar = $crntChar;
                continue;
            }

            // Handle Lam-Alef ligature (لآ، لأ، لإ، لا), including when harakat sit between Lam and Alef.
            if ($crntChar === 'ل' && $nextBaseChar !== null && $nextBaseChar !== '' && mb_strpos('آأإا', $nextBaseChar) !== false) {
                $ligature = $crntChar . $nextBaseChar;
                $ligForm = ($prevBaseChar !== null && !empty($this->glyphs[$prevBaseChar]['prevLink'])) ? 1 : 0;
                $output .= $this->hexToUtf8((string) $this->glyphs[$ligature][$ligForm]);
                $nextBaseChar = $ligature;
                continue;
            }

            // Skip standalone Alef when immediately preceded (ignoring harakat) by Lam so Lam-Alef forms cleanly.
            if (mb_strpos('آأإا', $crntChar) !== false && $prevBaseChar === 'ل') {
                $nextBaseChar = $crntChar;
                continue;
            }

            if ($this->isCombiningMark($crntChar)) {
                $output .= $this->convertCombiningMark($crntChar, $chars, $i, $prevBaseChar, $nextBaseChar);
                continue;
            }

            if ($prevBaseChar !== null && !empty($this->glyphs[$prevBaseChar]['prevLink'])) {
                $form++;
            }

            if ($nextBaseChar !== null && !empty($this->glyphs[$nextBaseChar]['nextLink'])) {
                $form += 2;
            }

            if (isset($this->glyphs[$crntChar][$form])) {
                $output .= $this->hexToUtf8((string) $this->glyphs[$crntChar][$form]);
            } else {
                $output .= $crntChar;
            }

            $nextBaseChar = $crntChar;
        }

        if ($number !== '') {
            $output .= $number;
        }

        return $output;
    }

    /**
     * @param array<int, string> $chars
     */
    private function findPreviousBaseChar(array $chars, int $index): ?string
    {
        for ($j = $index - 1; $j >= 0; $j--) {
            if (!$this->isCombiningMark($chars[$j])) {
                return $chars[$j];
            }
        }

        return ' ';
    }

    /**
     * @param array<int, string> $chars
     */
    private function convertCombiningMark(string $crntChar, array $chars, int $i, ?string $prevBaseChar, ?string $nextBaseChar): string
    {
        if ($crntChar === 'ّ') {
            $prevChar = $i > 0 ? $chars[$i - 1] : null;
            if ($prevChar !== null && mb_strpos(self::HARAKAT, $prevChar) !== false) {
                $prevLinks = $prevBaseChar !== null && !empty($this->glyphs[$prevBaseChar]['prevLink']);
                $nextLinks = $nextBaseChar !== null && !empty($this->glyphs[$nextBaseChar]['nextLink']);
                $form = ($prevLinks && $nextLinks) ? 3 : 0;

                return match ($prevChar) {
                    'ً' => "\u{0651}\u{064B}",
                    'ٌ' => "\u{FC5E}",
                    'ٍ' => "\u{FC5F}",
                    'َ' => $form === 3 ? "\u{FCF2}" : "\u{FC60}",
                    'ُ' => $form === 3 ? "\u{FCF3}" : "\u{FC61}",
                    'ِ' => $form === 3 ? "\u{FCF4}" : "\u{FC62}",
                    default => "\u{0651}",
                };
            }

            return "\u{0651}";
        }

        // Skip haraka if followed immediately by shadda (already emitted as combined ligature above).
        if (mb_strpos(self::HARAKAT, $crntChar) !== false && isset($chars[$i + 1]) && $chars[$i + 1] === 'ّ') {
            return '';
        }

        return $crntChar;
    }

    private function isCombiningMark(string $char): bool
    {
        if ($char === '') {
            return false;
        }

        if (mb_strpos(self::HARAKAT, $char) !== false || in_array($char, self::EXTRA_COMBINING_MARKS, true)) {
            return true;
        }

        return preg_match('/^\p{Mn}$/u', $char) === 1;
    }

    private function isDigit(string $char): bool
    {
        return ($char >= '0' && $char <= '9') || in_array($char, self::NUMERAL_HINDU, true);
    }

    /**
     * Identify Arabic byte ranges in UTF-8 string (safe port of ArPHP\I18N\Arabic::arIdentify).
     *
     * @return array<int, int>
     */
    private function identifyArabicFragments(string $str): array
    {
        $minAr = 55424; // U+0600 in UTF-8 2-byte integer form (0xD880)
        $maxAr = 56255; // U+06FF in UTF-8 2-byte integer form (0xDBBF)

        $probAr = false;
        $arFlag = false;
        $arRef = [];
        $max = strlen($str);

        if ($max === 0) {
            return [];
        }

        $ascii = unpack('C*', $str);
        $i = -1;

        while (++$i < $max) {
            $cDec = $ascii[$i + 1];

            // Ignore ASCII punctuation/digits within Arabic context
            if ($cDec >= 33 && $cDec <= 58) {
                continue;
            }

            if (!$probAr && ($cDec >= 216 && $cDec <= 219)) {
                $probAr = true;
                continue;
            }

            $pDec = $i > 0 ? $ascii[$i] : null;

            if ($probAr) {
                $utfDecCode = (($pDec ?? 0) << 8) + $cDec;
                if ($utfDecCode >= $minAr && $utfDecCode <= $maxAr) {
                    if (!$arFlag) {
                        $arFlag = true;
                        $sp = strlen(rtrim(substr($str, 0, max(0, $i - 1)))) - 1;
                        if ($sp >= 0 && $str[$sp] === '(') {
                            $arRef[] = $sp;
                        } else {
                            $arRef[] = max(0, $i - 1);
                        }
                    }
                } elseif ($arFlag) {
                    $arFlag = false;
                    $arRef[] = max(0, $i - 1);
                }

                $probAr = false;
                continue;
            }

            if ($arFlag && !preg_match('/^\s$/', $str[$i])) {
                $arFlag = false;
                $sp = $i - strlen(rtrim(substr($str, 0, $i)));
                $arRef[] = $i - $sp;
            }
        }

        if ($arFlag) {
            $arRef[] = $i;
        }

        return $arRef;
    }

    private function hexToUtf8(string $hex): string
    {
        $codepoint = hexdec($hex);
        $char = mb_chr((int) $codepoint, 'UTF-8');

        return $char !== false ? $char : '';
    }

    private function initGlyphs(): void
    {
        if ($this->glyphs !== null) {
            return;
        }

        $arPhpFile = (new ReflectionClass(Arabic::class))->getFileName();
        $glyphFile = dirname((string) $arPhpFile) . '/data/ar_glyphs.json';
        $decoded = json_decode((string) file_get_contents($glyphFile), true);

        $this->glyphs = is_array($decoded) ? $decoded : [];

        // ar_glyphs.json maps U+FB50 instead of standard U+0671 (Alef Wasla).
        if (!isset($this->glyphs["\u{0671}"]) && isset($this->glyphs["\u{FB50}"])) {
            $this->glyphs["\u{0671}"] = [
                '0' => '0671',
                '1' => 'FB51',
                '2' => '0671',
                '3' => 'FB51',
                'prevLink' => false,
                'nextLink' => true,
            ];
        }
    }
}
