<?php

declare(strict_types=1);

namespace MyFlash\LabelKit\Tests\Fixtures;

use MyFlash\LabelKit\Element;
use MyFlash\LabelKit\LabelTemplate;

final class Templates
{
    public static function withElements(): LabelTemplate
    {
        return LabelTemplate::make()
            ->grid(3, 8)
            ->labelSize(63.5, 35.0)
            ->margins(top: 1.5, right: 7.75, bottom: 1.5, left: 7.75)
            ->gaps(horizontalMm: 2.0, verticalMm: 2.0)
            ->elements([
                Element::qr('asset_tag', 2, 2, 20),
                Element::text('asset_tag', 24, 2, 37, 5, 7),
                Element::text('name', 24, 8, 37, 10, 6, 'L', 2),
                Element::code128('asset_tag', 2, 24, 20, 8),
                Element::badge('Refurbished', 24, 26, 20, 5)->visibleWhen('refurbished'),
            ]);
    }

    public static function landscape(): LabelTemplate
    {
        return LabelTemplate::make()
            ->landscape()
            ->grid(4, 5)
            ->labelSize(60, 30)
            ->margins(top: 10, right: 10, bottom: 10, left: 10)
            ->gaps(horizontalMm: 2.0, verticalMm: 2.0)
            ->elements([
                Element::qr('asset_tag', 2, 2, 20),
                Element::text('asset_tag', 24, 2, 34, 5, 7),
                Element::code128('asset_tag', 2, 24, 20, 6),
            ]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function items(int $count = 2): array
    {
        $items = [];

        for ($index = 1; $index <= $count; $index++) {
            $items[] = [
                'asset_tag' => sprintf('ONT-%03d', $index),
                'name' => $index === 1 ? 'ONT Huawei' : 'ONT ZTE',
                'refurbished' => $index % 2 === 0,
            ];
        }

        return $items;
    }
}
