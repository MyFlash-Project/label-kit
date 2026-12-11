<?php

declare(strict_types=1);

namespace MyFlash\LabelKit\Support;

final class Text
{
    public static function fontSizeMm(float $fontSizePt): float
    {
        return $fontSizePt * 0.352778;
    }

    public static function lineHeightMm(float $fontSizePt): float
    {
        return self::fontSizeMm($fontSizePt) * 1.2;
    }

    /**
     * @return array<int, string>
     */
    public static function lines(string $text, float $widthMm, float $fontSizePt, int $maxLines = 1): array
    {
        $text = trim(preg_replace('/\s+/u', ' ', $text) ?? $text);

        if ($text === '') {
            return [''];
        }

        $charWidthMm = max(0.1, self::fontSizeMm($fontSizePt) * 0.6);
        $charsPerLine = max(1, (int) floor($widthMm / $charWidthMm));
        $tokens = [];

        foreach (preg_split('/\s+/u', $text) ?: [] as $word) {
            if ($word === '') {
                continue;
            }

            while (mb_strlen($word) > $charsPerLine) {
                $tokens[] = mb_substr($word, 0, $charsPerLine);
                $word = mb_substr($word, $charsPerLine);
            }

            if ($word !== '') {
                $tokens[] = $word;
            }
        }

        $lines = [];
        $current = '';
        $truncated = false;

        foreach ($tokens as $token) {
            $candidate = $current === '' ? $token : $current.' '.$token;

            if (mb_strlen($candidate) <= $charsPerLine) {
                $current = $candidate;

                continue;
            }

            $lines[] = $current;

            if (count($lines) >= $maxLines) {
                $truncated = true;

                break;
            }

            $current = $token;
        }

        if (! $truncated && $current !== '' && count($lines) < $maxLines) {
            $lines[] = $current;
        }

        if ($lines === []) {
            $lines[] = '';
        }

        if ($truncated) {
            $lastIndex = count($lines) - 1;
            $lines[$lastIndex] = mb_substr($lines[$lastIndex], 0, max(1, $charsPerLine - 1)).'…';
        }

        return array_slice($lines, 0, $maxLines);
    }
}
