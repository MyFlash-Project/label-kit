<?php

declare(strict_types=1);

namespace MyFlash\LabelKit\Exceptions;

final class InvalidElementException extends LabelKitException
{
    public static function because(string $message): self
    {
        return new self($message);
    }
}
