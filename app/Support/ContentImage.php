<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Images uploaded from Image content fields in the admin, stored on the public disk.
 */
final class ContentImage
{
    public const DIRECTORY = 'content-images';

    /**
     * Whether a field value is a path this class stores, so it can be shown without exposing other files.
     */
    public static function isValidPath(string $path): bool
    {
        return (bool) preg_match('#^'.self::DIRECTORY.'/[A-Za-z0-9._-]+$#', $path) && ! str_contains($path, '..');
    }

    public static function url(string $path): string
    {
        return asset("storage/{$path}");
    }

    /**
     * A figure for the x-content.figure component from the {key}, {key}_alt and {key}_caption content values.
     *
     * @param  array<string, string>  $content
     * @return array{src: string, width: int, height: int, alt: string, caption: string, sources: array<int, array{src: string, width: int}>}|null
     */
    public static function figure(array $content, string $key): ?array
    {
        return self::make($content[$key] ?? '', $content["{$key}_alt"] ?? '', $content["{$key}_caption"] ?? '');
    }

    /**
     * A figure for the x-content.figure component, or null when the path is not a stored content image.
     *
     * @return array{src: string, width: int, height: int, alt: string, caption: string, sources: array<int, array{src: string, width: int}>}|null
     */
    public static function make(string $path, string $alt = '', string $caption = ''): ?array
    {
        $path = trim($path);

        if (! self::isValidPath($path) || ! Storage::disk('public')->exists($path)) {
            return null;
        }

        [$width, $height] = getimagesize(Storage::disk('public')->path($path)) ?: [0, 0];

        if ($width === 0) {
            return null;
        }

        return [
            'src' => "storage/{$path}",
            'width' => $width,
            'height' => $height,
            'alt' => trim($alt),
            'caption' => trim($caption),
            'sources' => [['src' => "storage/{$path}", 'width' => $width]],
        ];
    }
}
