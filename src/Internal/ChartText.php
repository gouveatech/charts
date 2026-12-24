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
    }

    /** @throws JsonException */
    public static function value(int|float $value): string
    {
        return json_encode($value, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION);
    }

    public static function coordinate(float $value): string
    {
        if (!is_finite($value)) {
            throw new InvalidArgumentException('SVG coordinates must be finite.');
        }

        $formatted = number_format($value, 3, '.', '');
        return rtrim(rtrim($formatted, '0'), '.');
    }

    public static function shortLabel(string $value, int $limit = 24): string
    {
        if (preg_match_all('/\X/u', $value, $matches) === false) {
            throw new InvalidArgumentException('The chart label could not be read as UTF-8.');
        }
        $graphemes = $matches[0];
        if (count($graphemes) <= $limit) {
            return $value;
        }

        return implode('', array_slice($graphemes, 0, $limit - 1)) . '…';
    }
}
