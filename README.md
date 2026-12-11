# MyFlash Label Kit

A framework-agnostic A4 label sheet layout, SVG preview, and PDF renderer for PHP.

The package handles the parts that are easy to get wrong:

- Grid math in millimetres.
- Margins, gaps, label sizes, and orientation.
- Row-major label positions.
- Start offset for a partially used sheet.
- QR Code and Code128 placement using `myflash-project/barcode-kit`.
- Text, logo, and badge elements.
- Multi-page SVG preview and PDF output.
- Optional cut marks.

It does **not** own a database schema, routes, controllers, or UI. Those stay in the
application.

## Requirements

- PHP 8.2+
- `myflash-project/barcode-kit` (installed automatically)
- `tecnickcom/tcpdf` (installed automatically)
- `ext-curl` (required by TCPDF)
- `ext-iconv` and `ext-xmlwriter` (required by barcode-kit)

## Installation

```bash
composer require myflash-project/label-kit
```

## Quick start

```php
use MyFlash\LabelKit\Element;
use MyFlash\LabelKit\LabelItem;
use MyFlash\LabelKit\LabelSheetRenderer;
use MyFlash\LabelKit\LabelTemplate;
use MyFlash\LabelKit\Enums\Paper;

$template = LabelTemplate::make()
    ->grid(3, 8)
    ->labelSize(63.5, 35.0)
    ->margins(top: 1.5, right: 7.75, bottom: 1.5, left: 7.75)
    ->gaps(horizontalMm: 2.0, verticalMm: 2.0)
    ->elements([
        Element::qr('asset_tag', 2, 2, 20),
        Element::text('asset_tag', 24, 2, 37, 5, 7),
        Element::text('name', 24, 8, 37, 10, 6, 'L', 2),
        Element::code128('asset_tag', 2, 24, 20, 8),
        Element::badge('Refurbished', 24, 26, 20, 5)->visibleWhen('refurbished'),
    ]);

$items = [
    LabelItem::make([
        'asset_tag' => 'ONT-001',
        'name' => 'ONT Huawei HG8245H',
        'refurbished' => false,
    ]),
    LabelItem::make([
        'asset_tag' => 'ONT-002',
        'name' => 'ONT ZTE F609',
        'refurbished' => true,
    ]),
];

$renderer = new LabelSheetRenderer;

$svg = $renderer->svg(
    template: $template,
    items: $items,
    paper: Paper::A4,
    page: 1,
    cutMarks: true,
);

$pdf = $renderer->pdf(
    template: $template,
    items: $items,
    paper: Paper::A4,
    cutMarks: true,
);
```

`$svg` is a complete A4 SVG sheet. `$pdf` is a binary PDF string.

## Preview

Preview is part of the package, not something every consumer should rebuild.

```php
$layout = $renderer->layout($template, Paper::A4, count($items));

$layout->toArray(); // page count, dimensions, positions in mm
$renderer->svg($template, $items, page: 1); // full-page SVG
```

The application handles the HTTP endpoint and UI, for example returning
`Content-Type: image/svg+xml` or embedding the SVG in a data URI.

This keeps the preview and the PDF on the same layout engine.

## Presets

```php
use MyFlash\LabelKit\Presets\A4Presets;

$template = A4Presets::threeByEight();   // 3 columns x 8 rows
$template = A4Presets::fourByTen();      // 4 columns x 10 rows
$template = A4Presets::fiveByThirteen(); // 5 columns x 13 rows
```

All presets are validated against A4.

## Elements

### Text

```php
Element::text(
    field: 'name',
    x: 24,
    y: 8,
    width: 37,
    height: 10,
    fontSize: 6,
    align: 'L',
    maxLines: 2,
);

Element::literal('PT MyFlash', 2, 30, 30, 4, 5);
```

### QR Code

```php
Element::qr('asset_tag', 2, 2, 20);
```

QR options are passed through to `barcode-kit`:

```php
Element::qr('asset_tag', 2, 2, 20, [
    'error_correction' => 'H',
    'margin' => 1,
    'foreground' => '#000000',
    'background' => 'transparent',
]);
```

### Code128

```php
Element::code128('asset_tag', 2, 24, 20, 8, [
    'width_factor' => 2,
    'foreground' => '#000000',
    'background' => null,
]);
```

### Image / logo

```php
Element::image('/path/to/logo.png', 2, 28, 12, 5);
Element::image('data:image/png;base64,...', 2, 28, 12, 5);
```

Local paths and data URIs are supported. Remote URLs are intentionally not fetched.

### Badge

```php
Element::badge('Refurbished', 24, 26, 20, 5, 6, [
    'background' => '#fee2e2',
    'foreground' => '#991b1b',
    'border_radius' => 1.0,
])->visibleWhen('refurbished');
```

### Conditional visibility

```php
Element::badge('Refurbished', ...)->visibleWhen('refurbished');
Element::text('warranty', ...)->visibleWhen('has_warranty', true);
```

The element is skipped when the item value does not match.

## Start offset

Use `startOffset` to skip label slots on the first page:

```php
$pdf = $renderer->pdf(
    template: $template,
    items: $items,
    startOffset: 5,
);
```

The offset must be smaller than the labels per page. It only affects the first
page; following pages start at the first slot.

## Cut marks

```php
$renderer->svg($template, $items, cutMarks: true);
$renderer->pdf($template, $items, cutMarks: true);
```

Cut marks draw a light border around each label cell.

## Error handling

All exceptions extend `MyFlash\LabelKit\Exceptions\LabelKitException`:

- `InvalidTemplateException` — grid does not fit, invalid offset, out-of-range page.
- `InvalidElementException` — invalid element box, field, font size, or alignment.

```php
use MyFlash\LabelKit\Exceptions\LabelKitException;

try {
    $pdf = $renderer->pdf($template, $items);
} catch (LabelKitException $exception) {
    // Handle invalid template or element.
}
```

## Framework agnostic

The package has no Laravel dependency. Instantiate `LabelSheetRenderer` directly,
or bind it in a Laravel container:

```php
$this->app->singleton(LabelSheetRenderer::class);
```

## Dependencies and licenses

This package is MIT licensed.

- `myflash-project/barcode-kit` (MIT) for QR and Code128 SVG rendering.
- `tecnickcom/tcpdf` (LGPL-3.0-or-later) for PDF output.

Review those licenses when distributing an application that uses this package.

## Testing

```bash
composer install
vendor/bin/phpunit
vendor/bin/pint --test
```

## Roadmap

- Additional symbologies through `barcode-kit`.
- More paper sizes.
- Optional free-form layout in addition to the grid.
- Optional cut-mark styles and calibration offsets.

## License

MIT. See [LICENSE.md](LICENSE.md).
