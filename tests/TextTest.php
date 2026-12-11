<?php

declare(strict_types=1);

namespace MyFlash\LabelKit\Tests;

use MyFlash\LabelKit\Support\Text;
use PHPUnit\Framework\TestCase;

final class TextTest extends TestCase
{
    public function test_it_wraps_text_to_multiple_lines(): void
    {
        $lines = Text::lines('ONT Huawei HG8245H dual band fiber modem', 30, 8, 2);

        $this->assertCount(2, $lines);
        $this->assertNotSame('', $lines[0]);
    }

    public function test_it_truncates_when_max_lines_is_reached(): void
    {
        $lines = Text::lines('This is a very long label description that will not fit on one line', 20, 8, 1);

        $this->assertCount(1, $lines);
        $this->assertStringEndsWith('…', $lines[0]);
    }

    public function test_it_handles_unicode_and_empty_text(): void
    {
        $this->assertSame([''], Text::lines('', 30, 8));
        $this->assertSame(['Pelanggan-ü'], Text::lines('Pelanggan-ü', 30, 8));
    }
}
