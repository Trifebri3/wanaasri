<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

class FileCompressionService
{
    /**
     * Compress and store an uploaded image (JPG, PNG, WEBP, GIF, SVG).
     * - Raster images are resized to fit within $maxDimension (preserving aspect ratio),
     *   auto-oriented via EXIF, and compressed to WebP (or JPEG fallback).
     * - SVG files are minified by stripping comments and excess whitespace.
     */
    public function storeCompressedImage(
        UploadedFile $file,
        string $directory = 'uploads',
        int $maxDimension = 1600,
        int $quality = 78
    ): string {
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: '');
        $mime = strtolower((string) $file->getMimeType());
        $directory = trim($directory, '/');

        // 1. Handle SVG minification
        if ($ext === 'svg' || str_contains($mime, 'svg')) {
            $raw = file_get_contents($file->getRealPath());
            $minified = preg_replace('/<!--.*?-->/s', '', $raw);
            $minified = preg_replace('/>\s+</', '><', $minified);
            $minified = trim(preg_replace('/\s{2,}/', ' ', $minified));

            $filename = Str::random(32) . '.svg';
            $relativePath = "{$directory}/{$filename}";
            Storage::disk('public')->put($relativePath, $minified);

            return '/storage/' . $relativePath;
        }

        // 2. Handle raster images via GD
        if (extension_loaded('gd')) {
            $realPath = $file->getRealPath();
            $imageInfo = @getimagesize($realPath);

            if ($imageInfo !== false) {
                [$origWidth, $origHeight, $imageType] = $imageInfo;
                $source = $this->createGdImage($realPath, $imageType);

                if ($source !== null) {
                    // Auto-orient JPEG from EXIF metadata
                    if ($imageType === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
                        $source = $this->fixExifOrientation($source, $realPath);
                        $origWidth = imagesx($source);
                        $origHeight = imagesy($source);
                    }

                    // Resize proportionally if larger than $maxDimension
                    $targetWidth = $origWidth;
                    $targetHeight = $origHeight;
                    if ($origWidth > $maxDimension || $origHeight > $maxDimension) {
                        $ratio = min($maxDimension / $origWidth, $maxDimension / $origHeight);
                        $targetWidth = max(1, (int) round($origWidth * $ratio));
                        $targetHeight = max(1, (int) round($origHeight * $ratio));
                    }

                    $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
                    imagealphablending($canvas, false);
                    imagesavealpha($canvas, true);
                    $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
                    imagefill($canvas, 0, 0, $transparent);

                    imagecopyresampled(
                        $canvas,
                        $source,
                        0,
                        0,
                        0,
                        0,
                        $targetWidth,
                        $targetHeight,
                        $origWidth,
                        $origHeight
                    );

                    // Encode as WebP if supported (best compression + transparency), else JPEG
                    $useWebp = function_exists('imagewebp');
                    $outExt = $useWebp ? 'webp' : 'jpg';
                    $filename = Str::random(32) . '.' . $outExt;
                    $relativePath = "{$directory}/{$filename}";

                    ob_start();
                    if ($useWebp) {
                        imagewebp($canvas, null, $quality);
                    } else {
                        // Flatten transparency onto white background for JPEG
                        $jpgCanvas = imagecreatetruecolor($targetWidth, $targetHeight);
                        $white = imagecolorallocate($jpgCanvas, 255, 255, 255);
                        imagefill($jpgCanvas, 0, 0, $white);
                        imagecopy($jpgCanvas, $canvas, 0, 0, 0, 0, $targetWidth, $targetHeight);
                        imagejpeg($jpgCanvas, null, $quality);
                        imagedestroy($jpgCanvas);
                    }
                    $binary = ob_get_clean();

                    imagedestroy($canvas);
                    imagedestroy($source);

                    if ($binary !== false && strlen($binary) > 0) {
                        Storage::disk('public')->put($relativePath, $binary);
                        return '/storage/' . $relativePath;
                    }
                }
            }
        }

        // Fallback if GD cannot decode a rare format
        $path = $file->store($directory, 'public');
        return '/storage/' . $path;
    }

    /**
     * Compress and store an uploaded document (PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, ZIP, etc.)
     * using ZipArchive DEFLATE level 9 so every document upload is compressed.
     *
     * @return array{url: string, size: string, type: string, compressed_bytes: int}
     */
    public function storeCompressedDocument(UploadedFile $file, string $directory = 'documents'): array
    {
        $directory = trim($directory, '/');
        $origExt = strtoupper($file->getClientOriginalExtension() ?: 'FILE');
        $origName = $file->getClientOriginalName();
        $baseSlug = Str::slug(pathinfo($origName, PATHINFO_FILENAME)) ?: 'document';

        if (class_exists(ZipArchive::class) && strtolower($origExt) !== 'zip') {
            $zipFilename = $baseSlug . '-' . Str::random(8) . '.zip';
            $relativePath = "{$directory}/{$zipFilename}";
            $disk = Storage::disk('public');

            // Ensure directory exists on disk
            $disk->makeDirectory($directory);
            $fullZipPath = $disk->path($relativePath);

            $zip = new ZipArchive();
            if ($zip->open($fullZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
                $entryName = $baseSlug . '.' . strtolower($origExt);
                $zip->addFile($file->getRealPath(), $entryName);
                $zip->setCompressionName($entryName, ZipArchive::CM_DEFLATE, 9);
                $zip->close();

                $compressedBytes = @filesize($fullZipPath) ?: $file->getSize();

                return [
                    'url' => '/storage/' . $relativePath,
                    'size' => $this->formatBytes($compressedBytes),
                    'type' => "ZIP ({$origExt})",
                    'compressed_bytes' => $compressedBytes,
                ];
            }
        }

        // Already a ZIP or ZipArchive unavailable
        $path = $file->store($directory, 'public');
        $bytes = $file->getSize();

        return [
            'url' => '/storage/' . $path,
            'size' => $this->formatBytes($bytes),
            'type' => $origExt,
            'compressed_bytes' => $bytes,
        ];
    }

    private function createGdImage(string $path, int $imageType)
    {
        return match ($imageType) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path) ?: null,
            IMAGETYPE_PNG => @imagecreatefrompng($path) ?: null,
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? (@imagecreatefromwebp($path) ?: null) : null,
            IMAGETYPE_GIF => @imagecreatefromgif($path) ?: null,
            default => null,
        };
    }

    private function fixExifOrientation($image, string $path)
    {
        $exif = @exif_read_data($path);
        if (!$exif || empty($exif['Orientation'])) {
            return $image;
        }

        return match ((int) $exif['Orientation']) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => $image,
        };
    }

    public function formatBytes(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 1) . ' MB';
        }
        return max(1, round($bytes / 1024, 1)) . ' KB';
    }
}
