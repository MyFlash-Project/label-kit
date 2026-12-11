<?php

declare(strict_types=1);

namespace MyFlash\LabelKit\Rendering;

use MyFlash\BarcodeKit\Barcode;
use MyFlash\LabelKit\DTO\LabelItem;
use MyFlash\LabelKit\DTO\LabelPosition;
use MyFlash\LabelKit\DTO\LayoutResult;
use MyFlash\LabelKit\Element;
use MyFlash\LabelKit\Enums\ElementType;
use MyFlash\LabelKit\Enums\Orientation;
use MyFlash\LabelKit\LabelTemplate;
use MyFlash\LabelKit\Support\Color;
use MyFlash\LabelKit\Support\File;
use MyFlash\LabelKit\Support\Text;
use TCPDF;
use Throwable;

final class TcpdfSheetRenderer
{
    /**
     * @param  array<int, LabelItem|array<string, mixed>>  $items
     */
    public function render(
        LabelTemplate $template,
        LayoutResult $layout,
        array $items,
        bool $cutMarks = false,
    ): string {
        $orientation = $template->orientation === Orientation::Landscape ? 'L' : 'P';

        $pdf = new TCPDF(
            $orientation,
            'mm',
            [$layout->pageWidth, $layout->pageHeight],
            true,
            'UTF-8',
            false,
        );

        $pdf->SetMargins(0, 0, 0);
        $pdf->SetAutoPageBreak(false);
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(false);
        $pdf->setCellPaddings(0, 0, 0, 0);
        $pdf->setImageScale(1);

        $pages = max(1, $layout->pageCount);

        for ($page = 1; $page <= $pages; $page++) {
            $pdf->AddPage();

            foreach ($layout->forPage($page) as $position) {
                $item = $items[$position->index] ?? null;

                if (is_array($item)) {
                    $item = LabelItem::make($item);
                }

                if (! $item instanceof LabelItem) {
                    continue;
                }

                if ($cutMarks) {
                    $pdf->SetDrawColor(209, 213, 219);
                    $pdf->SetLineWidth(0.15);
                    $pdf->Rect($position->x, $position->y, $position->width, $position->height);
                }

                foreach ($template->elements as $element) {
                    if (! $element->visibleFor($item)) {
                        continue;
                    }

                    $this->element($pdf, $element, $item, $position);
                }
            }
        }

        return $pdf->Output('', 'S');
    }

    private function element(TCPDF $pdf, Element $element, LabelItem $item, LabelPosition $position): void
    {
        match ($element->type) {
            ElementType::Text => $this->text($pdf, $element, $item, $position),
            ElementType::Qr, ElementType::Code128 => $this->barcode($pdf, $element, $item, $position),
            ElementType::Image => $this->image($pdf, $element, $position),
            ElementType::Badge => $this->badge($pdf, $element, $item, $position),
        };
    }

    private function text(TCPDF $pdf, Element $element, LabelItem $item, LabelPosition $position): void
    {
        $value = $element->resolvedValue($item);
        $lines = Text::lines($value, $element->width, (float) $element->fontSize, $element->maxLines);
        $lineHeight = $element->lineHeightMm();
        [$red, $green, $blue] = Color::rgb($element->color());

        $pdf->SetFont('helvetica', '', (float) $element->fontSize);
        $pdf->SetTextColor($red, $green, $blue);

        foreach ($lines as $index => $line) {
            $pdf->SetXY($position->x + $element->x, $position->y + $element->y + ($index * $lineHeight));
            $pdf->Cell(
                $element->width,
                $lineHeight,
                $line,
                0,
                0,
                $element->align,
                false,
                '',
                0,
                false,
                0,
                0,
                false,
                'T',
                'T',
            );
        }
    }

    private function barcode(TCPDF $pdf, Element $element, LabelItem $item, LabelPosition $position): void
    {
        $value = trim($element->resolvedValue($item));

        if ($value === '') {
            return;
        }

        $result = $element->type === ElementType::Qr
            ? Barcode::qr($value, $element->options)
            : Barcode::code128($value, $element->options);

        $x = $position->x + $element->x;
        $y = $position->y + $element->y;

        try {
            $pdf->ImageSVG('@'.$result->svg(), $x, $y, $element->width, $element->height, '', '', '', 0, false);

            return;
        } catch (Throwable) {
            // Fall back to TCPDF's native barcode renderer.
        }

        $pdf->write2DBarcode(
            $value,
            $element->type === ElementType::Qr ? 'QRCODE,H' : 'C128',
            $x,
            $y,
            $element->width,
            $element->height,
            [],
            'N',
        );
    }

    private function image(TCPDF $pdf, Element $element, LabelPosition $position): void
    {
        $source = File::forTcpdf((string) $element->source);

        if ($source === null) {
            return;
        }

        $pdf->Image(
            $source,
            $position->x + $element->x,
            $position->y + $element->y,
            $element->width,
            $element->height,
            '',
            '',
            '',
            true,
            300,
            '',
            false,
            false,
            0,
            false,
            false,
            false,
        );
    }

    private function badge(TCPDF $pdf, Element $element, LabelItem $item, LabelPosition $position): void
    {
        $value = $element->resolvedValue($item);

        if ($value === '') {
            return;
        }

        $background = (string) ($element->options['background'] ?? '#fee2e2');
        $foreground = (string) ($element->options['foreground'] ?? '#991b1b');
        $radius = (float) ($element->options['border_radius'] ?? 1.0);

        [$red, $green, $blue] = Color::rgb($background);
        $pdf->SetFillColor($red, $green, $blue);

        $x = $position->x + $element->x;
        $y = $position->y + $element->y;

        $pdf->RoundedRect($x, $y, $element->width, $element->height, $radius, '1111', 'F');

        [$red, $green, $blue] = Color::rgb($foreground);
        $pdf->SetTextColor($red, $green, $blue);
        $pdf->SetFont('helvetica', 'B', (float) $element->fontSize);
        $pdf->SetXY($x, $y);
        $pdf->Cell(
            $element->width,
            $element->height,
            $value,
            0,
            0,
            'C',
            false,
            '',
            0,
            false,
            0,
            0,
            false,
            'T',
            'M',
        );
    }
}
