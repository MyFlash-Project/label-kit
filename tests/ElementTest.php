<?php

declare(strict_types=1);

namespace MyFlash\LabelKit\Tests;

use MyFlash\LabelKit\DTO\LabelItem;
use MyFlash\LabelKit\Element;
use MyFlash\LabelKit\Exceptions\InvalidElementException;
use PHPUnit\Framework\TestCase;

final class ElementTest extends TestCase
{
    public function test_it_reads_values_from_the_item(): void
    {
        $item = LabelItem::make(['asset_tag' => 'ONT-001']);

        $this->assertSame('ONT-001', Element::text('asset_tag', 0, 0, 20, 5)->resolvedValue($item));
        $this->assertSame('ONT-001', Element::qr('asset_tag', 0, 0, 20)->resolvedValue($item));
        $this->assertSame('Fixed text', Element::literal('Fixed text', 0, 0, 20, 5)->resolvedValue($item));
    }

    public function test_it_supports_conditional_visibility(): void
    {
        $element = Element::badge('Refurbished', 0, 0, 20, 5)->visibleWhen('refurbished');

        $this->assertFalse($element->visibleFor(LabelItem::make(['refurbished' => false])));
        $this->assertTrue($element->visibleFor(LabelItem::make(['refurbished' => true])));
    }

    public function test_it_rejects_invalid_elements(): void
    {
        $this->expectException(InvalidElementException::class);

        Element::text('name', 0, 0, 0, 5)->validate();
    }
}
