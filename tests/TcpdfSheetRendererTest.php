<?php

declare(strict_types=1);

namespace MyFlash\LabelKit\Tests;

use MyFlash\LabelKit\LabelSheetRenderer;
use MyFlash\LabelKit\Tests\Fixtures\Templates;
use PHPUnit\Framework\TestCase;
use Smalot\PdfParser\Parser;

final class TcpdfSheetRendererTest extends TestCase
{
    public function test_it_renders_a_pdf_with_text_and_barcodes(): void
    {
        $contents = (new LabelSheetRenderer)->pdf(Templates::withElements(), Templates::items(2));

        $this->assertStringStartsWith('%PDF', $contents);
        $this->assertStringContainsString('%%EOF', $contents);

        $document = (new Parser)->parseContent($contents);

        $this->assertCount(1, $document->getPages());
        $this->assertStringContainsString('ONT-001', $document->getText());
        $this->assertStringContainsString('ONT-002', $document->getText());
        $this->assertStringContainsString('Refurbished', $document->getText());
    }

    public function test_it_renders_multiple_pages(): void
    {
        $contents = (new LabelSheetRenderer)->pdf(Templates::withElements(), Templates::items(25));
        $document = (new Parser)->parseContent($contents);

        $this->assertCount(2, $document->getPages());
        $this->assertStringContainsString('ONT-025', $document->getText());
    }

    public function test_it_handles_a_start_offset(): void
    {
        $contents = (new LabelSheetRenderer)->pdf(
            template: Templates::withElements(),
            items: Templates::items(2),
            startOffset: 23,
        );

        $document = (new Parser)->parseContent($contents);

        $this->assertCount(2, $document->getPages());
        $this->assertStringContainsString('ONT-001', $document->getText());
        $this->assertStringContainsString('ONT-002', $document->getText());
    }

    public function test_it_renders_landscape_pages(): void
    {
        $contents = (new LabelSheetRenderer)->pdf(
            template: Templates::landscape(),
            items: Templates::items(1),
        );

        $this->assertStringStartsWith('%PDF', $contents);
    }
}
