<?php

declare(strict_types=1);

namespace MyFlash\LabelKit\Tests;

use MyFlash\LabelKit\Element;
use MyFlash\LabelKit\Exceptions\InvalidTemplateException;
use MyFlash\LabelKit\LabelSheetRenderer;
use MyFlash\LabelKit\LabelTemplate;
use MyFlash\LabelKit\Tests\Fixtures\Templates;
use PHPUnit\Framework\TestCase;

final class SvgSheetRendererTest extends TestCase
{
    public function test_it_renders_a_svg_preview_with_text_and_barcodes(): void
    {
        $svg = (new LabelSheetRenderer)->svg(Templates::withElements(), Templates::items(2));

        $this->assertStringStartsWith('<svg', $svg);
        $this->assertStringContainsString('viewBox="0 0 210 297"', $svg);
        $this->assertStringContainsString('ONT-001', $svg);
        $this->assertStringContainsString('ONT-002', $svg);
        $this->assertSame(4, substr_count($svg, '<image'));
        $this->assertSame(1, substr_count($svg, 'Refurbished'));
    }

    public function test_it_renders_a_specific_page(): void
    {
        $svg = (new LabelSheetRenderer)->svg(
            template: Templates::withElements(),
            items: Templates::items(25),
            page: 2,
        );

        $this->assertStringContainsString('ONT-025', $svg);
        $this->assertStringNotContainsString('ONT-001', $svg);
    }

    public function test_it_renders_cut_marks(): void
    {
        $svg = (new LabelSheetRenderer)->svg(
            template: Templates::withElements(),
            items: Templates::items(1),
            cutMarks: true,
        );

        $this->assertStringContainsString('stroke="#d1d5db"', $svg);
    }

    public function test_it_rejects_an_out_of_range_page(): void
    {
        $this->expectException(InvalidTemplateException::class);

        (new LabelSheetRenderer)->svg(
            template: Templates::withElements(),
            items: Templates::items(1),
            page: 2,
        );
    }

    public function test_it_renders_image_elements(): void
    {
        $template = LabelTemplate::make()
            ->grid(1, 1)
            ->labelSize(50, 20)
            ->margins(0, 0, 0, 0)
            ->gaps(0, 0)
            ->elements([
                Element::image('data:image/png;base64,iVBORw0KGgo=', 0, 0, 10, 10),
            ]);

        $svg = (new LabelSheetRenderer)->svg($template, [['asset_tag' => 'ONT-001']]);

        $this->assertStringContainsString('data:image/png;base64,', $svg);
    }
}
