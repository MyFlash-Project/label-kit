<?php

declare(strict_types=1);

namespace MyFlash\LabelKit\Exceptions;

final class InvalidTemplateException extends LabelKitException
{
    public static function because(string $message): self
    {
        return new self($message);
    }
}
