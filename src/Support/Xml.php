<?php

declare(strict_types=1);

namespace MyFlash\LabelKit\Support;

final class Xml
{
    public static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}
