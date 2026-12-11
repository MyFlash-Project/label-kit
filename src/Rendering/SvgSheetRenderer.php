<?php

declare(strict_types=1);

namespace MyFlash\LabelKit\Rendering;

use MyFlash\BarcodeKit\Barcode;
use MyFlash\LabelKit\DTO\LabelItem;
use MyFlash\LabelKit\DTO\LabelPosition;
use MyFlash\LabelKit\DTO\LayoutResult;
use MyFlash\LabelKit\Element;
use MyFlash\LabelKit\Enums\ElementType;
use MyFlash\LabelKit\Exceptions\InvalidTemplateException;
use MyFlash\LabelKit\LabelTemplate;
use MyFlash\LabelKit\Support\File;
use MyFlash\LabelKit\Support\Text;
use MyFlash\LabelKit\Support\Xml;

final class SvgSheetRenderer
{
    /**
     * @param  array<int, LabelItem|array<string, mixed>>  $items
     */
    public function render(
        LabelTemplate $template,
        LayoutResult $layout,
        array $items,
        int $page = 1,
        bool $cutMarks = false,
    ): string {
        if ($page < 1) {
            throw InvalidTemplateException::because('Page number must be at least 1.');
        }

        if ($layout->pageCount > 0 && $page > $layout->pageCount) {
            throw InvalidTemplateException::because("Page {$page} does not exist.");
        }

        $width = $this->number($layout->pageWidth);
        $height = $this->number($layout->pageHeight);

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" '
            .'width="'.$width.'mm" height="'.$height.'mm" '
            .'viewBox="0 0 '.$width.' '.$height.'">';
        $svg .= '<rect width="100%" height="100%" fill="#ffffff"/>';

        foreach ($layout->forPage($page) as $position) {
            $item = $items[$position->index] ?? null;

            if (is_array($item)) {
                $item = LabelItem::make($item);
            }

            if (! $item instanceof LabelItem) {
                continue;
            }

            if ($cutMarks) {
                $svg .= '<rect x="'.$this->number($position->x).'" '
                    .'y="'.$this->number($position->y).'" '
                    .'width="'.$this->number($position->width).'" '
                    .'height="'.$this->number($position->height).'" '
                    .'fill="none" stroke="#d1d5db" stroke-width="0.15"/>';
            }

            foreach ($template->elements as $element) {
                if (! $element->visibleFor($item)) {
                    continue;
                }

                $svg .= $this->element($element, $item, $position);
            }
        }

        return $svg.'</svg>';
    }

    private function element(Element $element, LabelItem $item, LabelPosition $position): string
    {
        return match ($element->type) {
            ElementType::Text => $this->text($element, $item, $position),
            ElementType::Qr, ElementType::Code128 => $this->barcode($element, $item, $position),
            ElementType::Image => $this->image($element, $position),
            ElementType::Badge => $this->badge($element, $item, $position),
        };
    }

    private function text(Element $element, LabelItem $item, LabelPosition $position): string
    {
        $value = $element->resolvedValue($item);
        $lines = Text::lines($value, $element->width, (float) $element->fontSize, $element->maxLines);
        $fontSize = $element->fontSizeMm();
        $lineHeight = $element->lineHeightMm();
        $anchor = $this->anchor($element->align);
        $x = match ($element->align) {
            'C' => $position->x + $element->x + ($element->width / 2),
            'R' => $position->x + $element->x + $element->width,
            default => $position->x + $element->x,
        };

        $svg = '';

        foreach ($lines as $index => $line) {
            $y = $position->y + $element->y + $fontSize + ($index * $lineHeight);

            $svg .= '<text x="'.$this->number($x).'" y="'.$this->number($y).'" '
                .'font-family="Helvetica, Arial, sans-serif" '
                .'font-size="'.$this->number($fontSize).'" '
                .'fill="'.Xml::escape($element->color()).'" '
                .'text-anchor="'.$anchor.'">'
                .Xml::escape($line)
                .'</text>';
        }

        return $svg;
    }

    private function barcode(Element $element, LabelItem $item, LabelPosition $position): string
    {
        $value = trim($element->resolvedValue($item));

        if ($value === '') {
            return '';
        }

        $result = $element->type === ElementType::Qr
            ? Barcode::qr($value, $element->options)
            : Barcode::code128($value, $element->options);

        return '<image x="'.$this->number($position->x + $element->x).'" '
            .'y="'.$this->number($position->y + $element->y).'" '
            .'width="'.$this->number($element->width).'" '
            .'height="'.$this->number($element->height).'" '
            .'href="'.Xml::escape($result->dataUri()).'" '
            .'preserveAspectRatio="xMidYMid meet"/>';
    }

    private function image(Element $element, LabelPosition $position): string
    {
        $href = File::dataUri((string) $element->source);

        if ($href === null) {
            return '';
        }

        return '<image x="'.$this->number($position->x + $element->x).'" '
            .'y="'.$this->number($position->y + $element->y).'" '
            .'width="'.$this->number($element->width).'" '
            .'height="'.$this->number($element->height).'" '
            .'href="'.Xml::escape($href).'" '
            .'preserveAspectRatio="xMidYMid meet"/>';
    }

    private function badge(Element $element, LabelItem $item, LabelPosition $position): string
    {
        $value = $element->resolvedValue($item);

        if ($value === '') {
            return '';
        }

        $background = (string) ($element->options['background'] ?? '#fee2e2');
        $foreground = (string) ($element->options['foreground'] ?? '#991b1b');
        $radius = (float) ($element->options['border_radius'] ?? 1.0);
        $fontSize = $element->fontSizeMm();

        $x = $position->x + $element->x;
        $y = $position->y + $element->y;

        return '<rect x="'.$this->number($x).'" y="'.$this->number($y).'" '
            .'width="'.$this->number($element->width).'" '
            .'height="'.$this->number($element->height).'" '
            .'rx="'.$this->number($radius).'" '
            .'fill="'.Xml::escape($background).'"/>'
            .'<text x="'.$this->number($x + ($element->width / 2)).'" '
            .'y="'.$this->number($y + ($element->height / 2) + ($fontSize / 2)).'" '
            .'font-family="Helvetica, Arial, sans-serif" '
            .'font-size="'.$this->number($fontSize).'" '
            .'fill="'.Xml::escape($foreground).'" '
            .'text-anchor="middle">'
            .Xml::escape($value)
            .'</text>';
    }

    private function anchor(string $align): string
    {
        return match ($align) {
            'C' => 'middle',
            'R' => 'end',
            default => 'start',
        };
    }

    private function number(float $value): string
    {
        return rtrim(rtrim(number_format($value, 3, '.', ''), '0'), '.');
    }
}
