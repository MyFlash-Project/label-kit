<?php

declare(strict_types=1);

namespace MyFlash\LabelKit\Enums;

enum ElementType: string
{
    case Text = 'text';
    case Qr = 'qr';
    case Code128 = 'code128';
    case Image = 'image';
    case Badge = 'badge';
}
