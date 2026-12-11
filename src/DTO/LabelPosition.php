<?php

declare(strict_types=1);

namespace MyFlash\LabelKit\DTO;

final class LabelPosition
{
    public function __construct(
        public readonly int $index,
        public readonly int $page,
        public readonly int $row,
        public readonly int $column,
        public readonly float $x,
        public readonly float $y,
        public readonly float $width,
        public readonly float $height,
    ) {}

    /**
     * @return array<string, int|float>
     */
    public function toArray(): array
    {
        return [
            'index' => $this->index,
            'page' => $this->page,
            'row' => $this->row,
            'column' => $this->column,
            'x' => round($this->x, 3),
            'y' => round($this->y, 3),
            'width' => round($this->width, 3),
            'height' => round($this->height, 3),
        ];
    }
}
