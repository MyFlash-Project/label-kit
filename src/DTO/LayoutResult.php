<?php

declare(strict_types=1);

namespace MyFlash\LabelKit\DTO;

final class LayoutResult
{
    /**
     * @param  array<int, LabelPosition>  $positions
     */
    public function __construct(
        public readonly array $positions,
        public readonly int $pageCount,
        public readonly int $perPage,
        public readonly float $pageWidth,
        public readonly float $pageHeight,
        public readonly int $columns,
        public readonly int $rows,
        public readonly float $labelWidth,
        public readonly float $labelHeight,
    ) {}

    /**
     * @return array<int, LabelPosition>
     */
    public function forPage(int $page): array
    {
        return array_values(array_filter(
            $this->positions,
            static fn (LabelPosition $position): bool => $position->page === $page,
        ));
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'page_count' => $this->pageCount,
            'per_page' => $this->perPage,
            'page_width' => round($this->pageWidth, 3),
            'page_height' => round($this->pageHeight, 3),
            'columns' => $this->columns,
            'rows' => $this->rows,
            'label_width' => round($this->labelWidth, 3),
            'label_height' => round($this->labelHeight, 3),
            'positions' => array_map(
                static fn (LabelPosition $position): array => $position->toArray(),
                $this->positions,
            ),
        ];
    }
}
