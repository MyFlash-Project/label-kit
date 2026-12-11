<?php

declare(strict_types=1);

namespace MyFlash\LabelKit\Tests;

use MyFlash\LabelKit\Element;
use MyFlash\LabelKit\Enums\Paper;
use MyFlash\LabelKit\Exceptions\InvalidTemplateException;
use MyFlash\LabelKit\LabelTemplate;
use PHPUnit\Framework\TestCase;

final class LabelTemplateTest extends TestCase
{
    public function test_the_default_template_fits_a4(): void
    {
        LabelTemplate::make()->validate(Paper::A4);

        $this->addToAssertionCount(1);
    }

    public function test_it_reports_a_grid_that_is_too_wide(): void
    {
        $this->expectException(InvalidTemplateException::class);

        LabelTemplate::make()
            ->grid(5, 8)
            ->labelSize(50, 30)
            ->margins(0, 0, 0, 0)
            ->gaps(0, 0)
            ->validate(Paper::A4);
    }

    public function test_it_reports_an_element_outside_the_label(): void
    {
        $this->expectException(InvalidTemplateException::class);

        LabelTemplate::make()
            ->elements([
                Element::text('name', 60, 0, 10, 5),
            ])
            ->validate(Paper::A4);
    }

    public function test_it_swaps_page_dimensions_for_landscape(): void
    {
        $template = LabelTemplate::make()->landscape();

        $this->assertSame(297.0, $template->pageWidth(Paper::A4));
        $this->assertSame(210.0, $template->pageHeight(Paper::A4));
    }

    public function test_it_exposes_a_json_friendly_array(): void
    {
        $array = LabelTemplate::make()->toArray();

        $this->assertSame(3, $array['columns']);
        $this->assertSame(8, $array['rows']);
        $this->assertSame('portrait', $array['orientation']);
    }
}
