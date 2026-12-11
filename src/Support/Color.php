<?php

declare(strict_types=1);

namespace MyFlash\LabelKit\Support;

use MyFlash\LabelKit\Exceptions\LabelKitException;

final class Color
{
    /**
     * @return array{0: int, 1: int, 2: int}
     */
    public static function rgb(string $color): array
    {
        $color = strtolower(trim($color));

        if ($color === 'black') {
            return [0, 0, 0];
        }

        if ($color === 'white') {
            return [255, 255, 255];
        }

        if (preg_match('/^#([0-9a-f]{3})$/', $color, $matches) === 1) {
            return [
                (int) hexdec($matches[1][0].$matches[1][0]),
                (int) hexdec($matches[1][1].$matches[1][1]),
                (int) hexdec($matches[1][2].$matches[1][2]),
            ];
        }

        if (preg_match('/^#([0-9a-f]{6})$/', $color, $matches) === 1) {
            return [
                (int) hexdec(substr($matches[1], 0, 2)),
                (int) hexdec(substr($matches[1], 2, 2)),
                (int) hexdec(substr($matches[1], 4, 2)),
            ];
        }

        throw new LabelKitException("Unsupported color [{$color}].");
    }
}
