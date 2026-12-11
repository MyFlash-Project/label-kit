<?php

declare(strict_types=1);

namespace MyFlash\LabelKit\Presets;

use MyFlash\LabelKit\LabelTemplate;

final class A4Presets
{
    public static function threeByEight(): LabelTemplate
    {
        return LabelTemplate::make();
    }

    public static function fourByTen(): LabelTemplate
    {
        return LabelTemplate::make()
            ->grid(4, 10)
            ->labelSize(48.3, 25.4)
            ->margins(top: 12.5, right: 6.0, bottom: 12.5, left: 6.0)
            ->gaps(horizontalMm: 1.6, verticalMm: 2.0);
    }

    public static function fiveByThirteen(): LabelTemplate
    {
        return LabelTemplate::make()
            ->grid(5, 13)
            ->labelSize(38.1, 21.2)
            ->margins(top: 1.7, right: 6.75, bottom: 1.7, left: 6.75)
            ->gaps(horizontalMm: 1.5, verticalMm: 1.5);
    }

    /**
     * @return array<string, LabelTemplate>
     */
    public static function all(): array
    {
        return [
            '3x8' => self::threeByEight(),
            '4x10' => self::fourByTen(),
            '5x13' => self::fiveByThirteen(),
        ];
    }
}
