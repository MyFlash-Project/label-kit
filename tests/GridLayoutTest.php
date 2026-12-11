<?php

declare(strict_types=1);

namespace MyFlash\LabelKit\Tests;

use MyFlash\LabelKit\Enums\Paper;
use MyFlash\LabelKit\Exceptions\InvalidTemplateException;
use MyFlash\LabelKit\LabelTemplate;
use MyFlash\LabelKit\Layout\GridLayout;
use PHPUnit\Framework\TestCase;

final class GridLayoutTest extends TestCase
{
    public function test_it_calculates_row_major_positions(): void
    {
        $layout = (new GridLayout)->layout(LabelTemplate::make(), Paper::A4, 10);

        $this->assertSame(1, $layout->pageCount);
        $this->assertCount(10, $layout->positions);
        $this->assertSame(0, $layout->positions[0]->row);
        $this->assertSame(0, $layout->positions[0]->column);
        $this->assertSame(7.75, $layout->positions[0]->x);
        $this->assertSame(1.5, $layout->positions[0]->y);
        $this->assertSame(2, $layout->positions[7]->row);
        $this->assertSame(1, $layout->positions[7]->column);
    }

    public function test_it_supports_a_start_offset_for_a_partially_used_sheet(): void
    {
        $layout = (new GridLayout)->layout(LabelTemplate::make(), Paper::A4, 4, 22);

        $this->assertSame(2, $layout->pageCount);
        $this->assertSame(1, $layout->positions[0]->page);
        $this->assertSame(7, $layout->positions[0]->row);
        $this->assertSame(1, $layout->positions[0]->column);
        $this->assertSame(2, $layout->positions[2]->page);
        $this->assertSame(0, $layout->positions[2]->row);
        $this->assertSame(0, $layout->positions[2]->column);
    }

    public function test_it_rejects_an_offset_beyond_the_first_page(): void
    {
        $this->expectException(InvalidTemplateException::class);

        (new GridLayout)->layout(LabelTemplate::make(), Paper::A4, 1, 24);
    }

    public function test_it_supports_landscape_dimensions(): void
    {
        $layout = (new GridLayout)->layout(
            LabelTemplate::make()
                ->landscape()
                ->grid(3, 3)
                ->labelSize(50, 30)
                ->margins(10, 10, 10, 10)
                ->gaps(2, 2),
            Paper::A4,
            1,
        );

        $this->assertSame(297.0, $layout->pageWidth);
        $this->assertSame(210.0, $layout->pageHeight);
    }
}
