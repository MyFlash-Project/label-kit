<?php

declare(strict_types=1);

namespace MyFlash\LabelKit;

use MyFlash\LabelKit\DTO\LabelItem;
use MyFlash\LabelKit\Enums\ElementType;
use MyFlash\LabelKit\Exceptions\InvalidElementException;
use MyFlash\LabelKit\Support\Text;

final class Element
{
    public ElementType $type;

    public ?string $field = null;

    public ?string $text = null;

    public ?string $source = null;

    public float $x = 0.0;

    public float $y = 0.0;

    public float $width = 0.0;

    public float $height = 0.0;

    public int|float $fontSize = 8;

    public string $align = 'L';

    public int $maxLines = 1;

    /**
     * @var array<string, mixed>
     */
    public array $options = [];

    public ?string $visibleField = null;

    public mixed $visibleValue = true;

    private function __construct(ElementType $type)
    {
        $this->type = $type;
    }

    public static function text(
        string $field,
        float $x,
        float $y,
        float $width,
        float $height,
        int|float $fontSize = 8,
        string $align = 'L',
        int $maxLines = 1,
        array $options = [],
    ): self {
        $element = new self(ElementType::Text);
        $element->field = $field;
        $element->x = $x;
        $element->y = $y;
        $element->width = $width;
        $element->height = $height;
        $element->fontSize = $fontSize;
        $element->align = $align;
        $element->maxLines = $maxLines;
        $element->options = $options;

        return $element;
    }

    public static function literal(
        string $text,
        float $x,
        float $y,
        float $width,
        float $height,
        int|float $fontSize = 8,
        string $align = 'L',
        int $maxLines = 1,
        array $options = [],
    ): self {
        $element = self::text('', $x, $y, $width, $height, $fontSize, $align, $maxLines, $options);
        $element->text = $text;

        return $element;
    }

    public static function qr(
        string $field,
        float $x,
        float $y,
        float $size,
        array $options = [],
    ): self {
        $element = new self(ElementType::Qr);
        $element->field = $field;
        $element->x = $x;
        $element->y = $y;
        $element->width = $size;
        $element->height = $size;
        $element->options = $options;

        return $element;
    }

    public static function code128(
        string $field,
        float $x,
        float $y,
        float $width,
        float $height,
        array $options = [],
    ): self {
        $element = new self(ElementType::Code128);
        $element->field = $field;
        $element->x = $x;
        $element->y = $y;
        $element->width = $width;
        $element->height = $height;
        $element->options = $options;

        return $element;
    }

    public static function image(
        string $source,
        float $x,
        float $y,
        float $width,
        float $height,
        array $options = [],
    ): self {
        $element = new self(ElementType::Image);
        $element->source = $source;
        $element->x = $x;
        $element->y = $y;
        $element->width = $width;
        $element->height = $height;
        $element->options = $options;

        return $element;
    }

    public static function badge(
        string $text,
        float $x,
        float $y,
        float $width,
        float $height,
        int|float $fontSize = 6,
        array $options = [],
    ): self {
        $element = new self(ElementType::Badge);
        $element->text = $text;
        $element->x = $x;
        $element->y = $y;
        $element->width = $width;
        $element->height = $height;
        $element->fontSize = $fontSize;
        $element->align = 'C';
        $element->options = $options;

        return $element;
    }

    public function visibleWhen(string $field, mixed $value = true): self
    {
        $this->visibleField = $field;
        $this->visibleValue = $value;

        return $this;
    }

    public function visibleFor(LabelItem $item): bool
    {
        if ($this->visibleField === null) {
            return true;
        }

        $value = $item->get($this->visibleField);

        if ($this->visibleValue === true) {
            return (bool) $value;
        }

        return $value == $this->visibleValue;
    }

    public function resolvedValue(LabelItem $item): string
    {
        if ($this->type === ElementType::Badge) {
            return (string) $this->text;
        }

        if ($this->type === ElementType::Text && $this->text !== null) {
            return $this->text;
        }

        if ($this->type === ElementType::Image) {
            return (string) $this->source;
        }

        return $this->field !== null ? (string) $item->get($this->field, '') : '';
    }

    public function validate(): void
    {
        if ($this->width <= 0 || $this->height <= 0) {
            throw InvalidElementException::because('Element width and height must be greater than zero.');
        }

        if ($this->x < 0 || $this->y < 0) {
            throw InvalidElementException::because('Element position must not be negative.');
        }

        if ($this->type === ElementType::Image) {
            if ($this->source === null || $this->source === '') {
                throw InvalidElementException::because('Image elements require a source.');
            }

            return;
        }

        if ($this->type === ElementType::Badge) {
            if ($this->text === null || $this->text === '') {
                throw InvalidElementException::because('Badge elements require text.');
            }
        } elseif ($this->type === ElementType::Text && $this->text !== null) {
            // Literal text is valid without a field.
        } elseif ($this->field === null || $this->field === '') {
            throw InvalidElementException::because('Text and barcode elements require a field.');
        }

        if ((float) $this->fontSize <= 0) {
            throw InvalidElementException::because('Element font size must be greater than zero.');
        }

        if (! in_array($this->align, ['L', 'C', 'R'], true)) {
            throw InvalidElementException::because('Element alignment must be L, C, or R.');
        }

        if ($this->maxLines < 1) {
            throw InvalidElementException::because('Element max lines must be at least 1.');
        }
    }

    public function fontSizeMm(): float
    {
        return Text::fontSizeMm((float) $this->fontSize);
    }

    public function lineHeightMm(): float
    {
        return Text::lineHeightMm((float) $this->fontSize);
    }

    public function color(): string
    {
        return (string) ($this->options['color'] ?? '#111827');
    }
}
