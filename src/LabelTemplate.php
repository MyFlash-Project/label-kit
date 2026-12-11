<?php

declare(strict_types=1);

namespace MyFlash\LabelKit;

use MyFlash\LabelKit\Enums\Orientation;
use MyFlash\LabelKit\Enums\Paper;
use MyFlash\LabelKit\Exceptions\InvalidTemplateException;

final class LabelTemplate
{
    public int $columns = 3;

    public int $rows = 8;

    public float $widthMm = 63.5;

    public float $heightMm = 35.0;

    public float $marginTop = 1.5;

    public float $marginRight = 7.75;

    public float $marginBottom = 1.5;

    public float $marginLeft = 7.75;

    public float $gapXMm = 2.0;

    public float $gapYMm = 2.0;

    public Orientation $orientation = Orientation::Portrait;

    /**
     * @var array<int, Element>
     */
    public array $elements = [];

    public static function make(): self
    {
        return new self;
    }

    public function grid(int $columns, int $rows): self
    {
        $this->columns = $columns;
        $this->rows = $rows;

        return $this;
    }

    public function labelSize(float $widthMm, float $heightMm): self
    {
        $this->widthMm = $widthMm;
        $this->heightMm = $heightMm;

        return $this;
    }

    public function margins(float $top, float $right, float $bottom, float $left): self
    {
        $this->marginTop = $top;
        $this->marginRight = $right;
        $this->marginBottom = $bottom;
        $this->marginLeft = $left;

        return $this;
    }

    public function gaps(float $horizontalMm, float $verticalMm): self
    {
        $this->gapXMm = $horizontalMm;
        $this->gapYMm = $verticalMm;

        return $this;
    }

    public function orientation(Orientation $orientation): self
    {
        $this->orientation = $orientation;

        return $this;
    }

    public function portrait(): self
    {
        return $this->orientation(Orientation::Portrait);
    }

    public function landscape(): self
    {
        return $this->orientation(Orientation::Landscape);
    }

    /**
     * @param  array<int, Element>  $elements
     */
    public function elements(array $elements): self
    {
        $this->elements = array_values($elements);

        return $this;
    }

    public function addElement(Element $element): self
    {
        $this->elements[] = $element;

        return $this;
    }

    public function perPage(): int
    {
        return $this->columns * $this->rows;
    }

    public function pageWidth(Paper $paper): float
    {
        return $this->orientation === Orientation::Landscape
            ? $paper->heightMm()
            : $paper->widthMm();
    }

    public function pageHeight(Paper $paper): float
    {
        return $this->orientation === Orientation::Landscape
            ? $paper->widthMm()
            : $paper->heightMm();
    }

    public function validate(Paper $paper = Paper::A4): void
    {
        if ($this->columns < 1 || $this->rows < 1) {
            throw InvalidTemplateException::because('Columns and rows must be at least 1.');
        }

        if ($this->widthMm <= 0 || $this->heightMm <= 0) {
            throw InvalidTemplateException::because('Label width and height must be greater than zero.');
        }

        foreach ([
            'margin top' => $this->marginTop,
            'margin right' => $this->marginRight,
            'margin bottom' => $this->marginBottom,
            'margin left' => $this->marginLeft,
            'horizontal gap' => $this->gapXMm,
            'vertical gap' => $this->gapYMm,
        ] as $name => $value) {
            if ($value < 0) {
                throw InvalidTemplateException::because("The {$name} must not be negative.");
            }
        }

        $requiredWidth = $this->marginLeft
            + $this->marginRight
            + ($this->columns * $this->widthMm)
            + (($this->columns - 1) * $this->gapXMm);

        $requiredHeight = $this->marginTop
            + $this->marginBottom
            + ($this->rows * $this->heightMm)
            + (($this->rows - 1) * $this->gapYMm);

        if ($requiredWidth > $this->pageWidth($paper) + 0.01) {
            throw InvalidTemplateException::because(sprintf(
                'The grid needs %.3f mm of width but the page only has %.3f mm.',
                $requiredWidth,
                $this->pageWidth($paper),
            ));
        }

        if ($requiredHeight > $this->pageHeight($paper) + 0.01) {
            throw InvalidTemplateException::because(sprintf(
                'The grid needs %.3f mm of height but the page only has %.3f mm.',
                $requiredHeight,
                $this->pageHeight($paper),
            ));
        }

        foreach ($this->elements as $element) {
            if (! $element instanceof Element) {
                throw InvalidTemplateException::because('Template elements must be instances of Element.');
            }

            $element->validate();

            if ($element->x + $element->width > $this->widthMm + 0.01) {
                throw InvalidTemplateException::because('An element extends beyond the label width.');
            }

            if ($element->y + $element->height > $this->heightMm + 0.01) {
                throw InvalidTemplateException::because('An element extends beyond the label height.');
            }
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'columns' => $this->columns,
            'rows' => $this->rows,
            'width_mm' => $this->widthMm,
            'height_mm' => $this->heightMm,
            'margin_top' => $this->marginTop,
            'margin_right' => $this->marginRight,
            'margin_bottom' => $this->marginBottom,
            'margin_left' => $this->marginLeft,
            'gap_x_mm' => $this->gapXMm,
            'gap_y_mm' => $this->gapYMm,
            'orientation' => $this->orientation->value,
        ];
    }
}
