<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Upload ke public/uploads/<folder>/ (kompatibel InfinityFree, tanpa storage:link).
 */
class PublicUploader
{
    /** @return string path relatif, mis. "uploads/recipes/xxxx.jpg" */
    public static function store(UploadedFile $file, string $folder): string
    {
        $folder = trim(preg_replace('/[^A-Za-z0-9_\/-]/', '', $folder) ?? '', '/');
        $relativeDir = 'uploads/'.($folder !== '' ? $folder : 'misc');
        $dir = public_path($relativeDir);

        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        self::ensureGuard();

        $extension = strtolower($file->extension() ?: 'bin'); // dari MIME, bukan nama klien
        $name = Str::uuid()->toString().'.'.$extension;

        $file->move($dir, $name);

        return $relativeDir.'/'.$name;
    }

    /** Hapus file upload. Hanya path "uploads/..." yang boleh dihapus. */
    public static function delete(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'uploads/') || str_contains($path, '..')) {
            return;
        }

        $full = public_path($path);
        if (is_file($full)) {
            @unlink($full);
        }
    }

    /** Tolak eksekusi skrip di dalam public/uploads. */
    protected static function ensureGuard(): void
    {
        $htaccess = public_path('uploads/.htaccess');
        if (! is_file($htaccess)) {
            @file_put_contents($htaccess, "<FilesMatch \"\\.(php|phtml|phar|php[0-9])$\">\n    Require all denied\n</FilesMatch>\n");
        }
    }
}
