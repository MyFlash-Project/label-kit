<?php

declare(strict_types=1);

namespace MyFlash\LabelKit\Support;

final class File
{
    public static function dataUri(string $source): ?string
    {
        if (str_starts_with($source, 'data:')) {
            return $source;
        }

        if (! is_file($source) || ! is_readable($source)) {
            return null;
        }

        $contents = file_get_contents($source);

        if ($contents === false) {
            return null;
        }

        return 'data:'.self::mimeType($source).';base64,'.base64_encode($contents);
    }

    public static function forTcpdf(string $source): ?string
    {
        if (str_starts_with($source, 'data:')) {
            $comma = strpos($source, ',');

            if ($comma === false) {
                return null;
            }

            $contents = base64_decode(substr($source, $comma + 1), true);

            return $contents === false ? null : '@'.$contents;
        }

        return is_file($source) && is_readable($source) ? $source : null;
    }

    private static function mimeType(string $path): string
    {
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);

            if ($finfo !== false) {
                $mime = finfo_file($finfo, $path);
                finfo_close($finfo);

                if (is_string($mime) && $mime !== '') {
                    return $mime;
                }
            }
        }

        return match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'png' => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'webp' => 'image/webp',
            default => 'application/octet-stream',
        };
    }
}
