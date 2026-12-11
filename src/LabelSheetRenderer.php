<?php

declare(strict_types=1);

namespace MyFlash\LabelKit;

use MyFlash\LabelKit\DTO\LabelItem;
use MyFlash\LabelKit\DTO\LayoutResult;
use MyFlash\LabelKit\Enums\Paper;
use MyFlash\LabelKit\Layout\GridLayout;
use MyFlash\LabelKit\Rendering\SvgSheetRenderer;
use MyFlash\LabelKit\Rendering\TcpdfSheetRenderer;

final class LabelSheetRenderer
{
    public function __construct(
        private readonly GridLayout $layout = new GridLayout,
        private readonly SvgSheetRenderer $svgRenderer = new SvgSheetRenderer,
        private readonly TcpdfSheetRenderer $pdfRenderer = new TcpdfSheetRenderer,
    ) {}

    public function layout(
        LabelTemplate $template,
        Paper $paper = Paper::A4,
        int $itemCount = 0,
        int $startOffset = 0,
    ): LayoutResult {
        return $this->layout->layout($template, $paper, $itemCount, $startOffset);
    }

    /**
     * @param  array<int, LabelItem|array<string, mixed>>  $items
     */
    public function svg(
        LabelTemplate $template,
        array $items,
        Paper $paper = Paper::A4,
        int $page = 1,
        int $startOffset = 0,
        bool $cutMarks = false,
    ): string {
        $items = $this->normalizeItems($items);
        $layout = $this->layout($template, $paper, count($items), $startOffset);

        return $this->svgRenderer->render($template, $layout, $items, $page, $cutMarks);
    }

    /**
     * @param  array<int, LabelItem|array<string, mixed>>  $items
     */
    public function previewSvg(
        LabelTemplate $template,
        array $items,
        Paper $paper = Paper::A4,
        int $page = 1,
        int $startOffset = 0,
        bool $cutMarks = false,
    ): string {
        return $this->svg($template, $items, $paper, $page, $startOffset, $cutMarks);
    }

    /**
     * @param  array<int, LabelItem|array<string, mixed>>  $items
     */
    public function pdf(
        LabelTemplate $template,
        array $items,
        Paper $paper = Paper::A4,
        int $startOffset = 0,
        bool $cutMarks = false,
    ): string {
        $items = $this->normalizeItems($items);
        $layout = $this->layout($template, $paper, count($items), $startOffset);

        return $this->pdfRenderer->render($template, $layout, $items, $cutMarks);
    }

    public function pageCount(
        LabelTemplate $template,
        int $itemCount,
        Paper $paper = Paper::A4,
        int $startOffset = 0,
    ): int {
        return $this->layout($template, $paper, $itemCount, $startOffset)->pageCount;
    }

    /**
     * @param  array<int, LabelItem|array<string, mixed>>  $items
     * @return array<int, LabelItem>
     */
    private function normalizeItems(array $items): array
    {
        return array_map(
            static fn (LabelItem|array $item): LabelItem => $item instanceof LabelItem
                ? $item
                : LabelItem::make($item),
            $items,
        );
    }
}
