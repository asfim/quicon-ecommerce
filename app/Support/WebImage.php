<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Serves a resized WebP copy of a local image. The copy is created on first use and reused afterwards.
 * Anything that cannot be converted (remote URL, SVG, missing file, no GD) keeps its original URL.
 */
class WebImage
{
    public static function url(?string $url, int $maxWidth = 800): ?string
    {
        $source = self::sourcePath((string) $url);

        if ($source === null) {
            return $url;
        }

        $name = 'optimized/'.md5($source.'|'.filemtime($source).'|'.$maxWidth).'.webp';
        $disk = Storage::disk('public');

        if (! $disk->exists($name) && ! self::convert($source, $disk->path($name), $maxWidth)) {
            return $url;
        }

        // A zero byte copy marks an image that WebP does not make smaller.
        return $disk->size($name) > 0 ? asset('storage/'.$name) : $url;
    }

    private static function sourcePath(string $url): ?string
    {
        $path = rawurldecode((string) parse_url($url, PHP_URL_PATH));
        $host = parse_url($url, PHP_URL_HOST);

        if (($host && $host !== parse_url(asset(''), PHP_URL_HOST)) || str_contains($path, '..')) {
            return null;
        }

        if (! preg_match('#/(storage|frontend/images)/(.+\.(?:png|jpe?g))$#i', $path, $match)) {
            return null;
        }

        $file = $match[1] === 'storage'
            ? Storage::disk('public')->path($match[2])
            : public_path('frontend/images/'.$match[2]);

        return is_file($file) ? $file : null;
    }

    private static function convert(string $source, string $target, int $maxWidth): bool
    {
        if (! function_exists('imagewebp')) {
            return false;
        }

        $size = @getimagesize($source);

        // Very large images would exhaust PHP memory.
        if (! $size || $size[0] * $size[1] > 16_000_000) {
            return false;
        }

        $image = @imagecreatefromstring((string) file_get_contents($source));

        if (! $image) {
            return false;
        }

        imagepalettetotruecolor($image);

        if ($size[0] > $maxWidth) {
            $height = max(1, (int) round($size[1] * $maxWidth / $size[0]));
            $resized = imagecreatetruecolor($maxWidth, $height);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $maxWidth, $height, $size[0], $size[1]);
            $image = $resized;
        }

        imagealphablending($image, false);
        imagesavealpha($image, true);

        if (! is_dir(dirname($target))) {
            @mkdir(dirname($target), 0755, true);
        }

        if (! @imagewebp($image, $target, 80)) {
            return false;
        }

        clearstatcache(true, $target);

        if (filesize($target) >= filesize($source)) {
            file_put_contents($target, '');
        }

        return true;
    }
}
