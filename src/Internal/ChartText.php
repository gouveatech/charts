<?php

declare(strict_types=1);

namespace GouveaTech\Charts\Internal;

use InvalidArgumentException;
use JsonException;

/** @internal Shared validation and formatting for generated SVG text and coordinates. */
final class ChartText
{
    private function __construct()
    {
    }

    public static function assert(string $value, string $field, int $maxBytes): void
    {
        if (trim($value) === '' || strlen($value) > $maxBytes) {
            throw new InvalidArgumentException($field . ' must be non-empty and at most ' . $maxBytes . ' bytes.');
        }
        if (preg_match('//u', $value) !== 1 || preg_match('/[\p{Cc}\x{FFFE}\x{FFFF}]/u', $value) === 1) {
            throw new InvalidArgumentException($field . ' must be valid printable UTF-8.');
        }
        // Text made only of spaces, format characters (zero-width, BOM, bidi controls) or combining marks would
        // produce an empty accessible name or description.
        if (preg_match('/[^\p{Z}\p{Cf}\p{M}\s]/u', $value) !== 1) {
            throw new InvalidArgumentException($field . ' must contain at least one visible character.');
        }
    }

    /** @throws JsonException */
    public static function value(int|float $value): string
    {
        if ($value == 0) {
            $value = is_float($value) ? 0.0 : 0; // never print negative zero
        }

        return json_encode($value, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION);
    }

    /**
     * A short visible number that keeps the order of magnitude: the exact value when it has at most 10 characters,
     * otherwise four significant digits in scientific notation. The exact value stays in the SVG metadata.
     */
    public static function compactValue(int|float $value): string
    {
        $exact = self::value($value);
        if (strlen($exact) <= 10) {
            return $exact;
        }

        $compact = sprintf('%.4g', (float) $value);
        return str_contains($compact, 'e') ? (string) preg_replace('/e([+-])0*(\d)/', 'e$1$2', $compact) : $compact;
    }

    /**
     * Estimated rendered width: emoji count as 1.3 em, other wide East Asian graphemes and W, M, @, %, Œ, Æ as 1 em,
     * other capital letters as 0.8 em and the rest as $em. It is an estimate; renderers clip text columns so it can never overlap the plot.
     */
    public static function estimatedWidth(string $value, float $fontSize, float $em = 0.62): float
    {
        $width = 0.0;
        foreach (self::graphemes($value) as $grapheme) {
            $width += self::graphemeEm($grapheme, $em) * $fontSize;
        }

        return $width;
    }

    /** Shorten a label with an ellipsis so that its estimated width fits $maxWidth. */
    public static function fitLabel(string $value, float $maxWidth, float $fontSize, float $em = 0.62): string
    {
        if (self::estimatedWidth($value, $fontSize, $em) <= $maxWidth) {
            return $value;
        }
        $budget = $maxWidth - ($fontSize * 1.0); // room for the ellipsis
        $kept = '';
        $width = 0.0;
        foreach (self::graphemes($value) as $grapheme) {
            $width += self::graphemeEm($grapheme, $em) * $fontSize;
            if ($width > $budget) {
                break;
            }
            $kept .= $grapheme;
        }

        return rtrim($kept) . '…';
    }

    /** @return list<string> */
    private static function graphemes(string $value): array
    {
        // A portable cluster: one base code point plus combining marks, variation selectors, skin-tone
        // modifiers and ZWJ-joined code points. PCRE2 before 10.43 (PHP 8.1–8.3 builds) merges
        // consecutive emoji into one \X match, so \X cannot be used for width estimation.
        if (preg_match_all('/\P{M}(?:[\p{M}\x{FE00}-\x{FE0F}\x{1F3FB}-\x{1F3FF}]|\x{200D}\P{M})*|\p{M}+/su', $value, $matches) === false) {
            throw new InvalidArgumentException('The chart label could not be read as UTF-8.');
        }

        return $matches[0];
    }

    private static function graphemeEm(string $grapheme, float $em): float
    {
        if (preg_match('/^[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u', $grapheme) === 1) {
            return 1.3;
        }
        if (preg_match('/^[\x{1100}-\x{115F}\x{2E80}-\x{A4CF}\x{AC00}-\x{D7A3}\x{F900}-\x{FAFF}\x{FE30}-\x{FE4F}\x{FF00}-\x{FF60}\x{FFE0}-\x{FFE6}\x{20000}-\x{3FFFD}]/u', $grapheme) === 1) {
            return 1.0;
        }

        if (preg_match('/^[WM@%ŒÆ]/u', $grapheme) === 1) {
            return 1.0;
        }

        return preg_match('/^\p{Lu}/u', $grapheme) === 1 ? max($em, 0.8) : $em;
    }

    public static function coordinate(float $value): string
    {
        if (!is_finite($value)) {
            throw new InvalidArgumentException('SVG coordinates must be finite.');
        }

        $formatted = number_format($value, 3, '.', '');
        return rtrim(rtrim($formatted, '0'), '.');
    }
}
