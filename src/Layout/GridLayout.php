<?php

declare(strict_types=1);

namespace MyFlash\LabelKit\Layout;

use MyFlash\LabelKit\DTO\LabelPosition;
use MyFlash\LabelKit\DTO\LayoutResult;
use MyFlash\LabelKit\Enums\Paper;
use MyFlash\LabelKit\Exceptions\InvalidTemplateException;
use MyFlash\LabelKit\LabelTemplate;

final class GridLayout
{
    public function layout(
        LabelTemplate $template,
        Paper $paper = Paper::A4,
        int $itemCount = 0,
        int $startOffset = 0,
    ): LayoutResult {
        $template->validate($paper);

        if ($itemCount < 0) {
            throw InvalidTemplateException::because('Item count must not be negative.');
        }

        if ($startOffset < 0) {
            throw InvalidTemplateException::because('Start offset must not be negative.');
        }

        $perPage = $template->perPage();

        if ($startOffset >= $perPage) {
            throw InvalidTemplateException::because('Start offset must be smaller than the labels per page.');
        }

        $pageCount = $itemCount === 0
            ? 0
            : (int) ceil(($startOffset + $itemCount) / $perPage);

        $positions = [];

        for ($index = 0; $index < $itemCount; $index++) {
            $slot = $startOffset + $index;
            $page = intdiv($slot, $perPage) + 1;
            $slotOnPage = $slot % $perPage;
            $row = intdiv($slotOnPage, $template->columns);
            $column = $slotOnPage % $template->columns;

            $positions[] = new LabelPosition(
                index: $index,
                page: $page,
                row: $row,
                column: $column,
                x: $template->marginLeft + ($column * ($template->widthMm + $template->gapXMm)),
                y: $template->marginTop + ($row * ($template->heightMm + $template->gapYMm)),
                width: $template->widthMm,
                height: $template->heightMm,
            );
        }

        return new LayoutResult(
            positions: $positions,
            pageCount: $pageCount,
            perPage: $perPage,
            pageWidth: $template->pageWidth($paper),
            pageHeight: $template->pageHeight($paper),
            columns: $template->columns,
            rows: $template->rows,
            labelWidth: $template->widthMm,
            labelHeight: $template->heightMm,
        );
    }
}
