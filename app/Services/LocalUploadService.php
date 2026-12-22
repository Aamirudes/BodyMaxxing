<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use InvalidArgumentException;

class LocalUploadService
{
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'pdf', 'mp4', 'webm'];

    /**
     * Store an uploaded file directly inside public/uploads/{folder}/
     * so it works reliably on Hostinger shared hosting without symlinks.
     *
     * Returns a relative web path like "/uploads/products/<uuid>.jpg".
     */
    public function store(UploadedFile $file, string $folder): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'png');
        if (! in_array($ext, self::ALLOWED_EXTENSIONS, true)) {
            throw new InvalidArgumentException("Unsupported file type: .{$ext}");
        }

        $safeFolder = trim(preg_replace('/[^a-zA-Z0-9_\-\/]/', '', $folder), '/');
        if ($safeFolder === '') {
            $safeFolder = 'general';
        }

        $baseDir = public_path(config('gymbuds.upload_dir', 'uploads').'/'.$safeFolder);
        if (! File::exists($baseDir)) {
            File::makeDirectory($baseDir, 0755, true);
        }

        $filename = Str::uuid()->toString().'.'.$ext;
        $file->move($baseDir, $filename);

        return '/'.config('gymbuds.upload_dir', 'uploads').'/'.$safeFolder.'/'.$filename;
    }

    public function delete(?string $relativePath): void
    {
        if (! $relativePath || str_starts_with($relativePath, 'http')) {
            return;
        }

        $clean = ltrim($relativePath, '/');
        if (! str_starts_with($clean, config('gymbuds.upload_dir', 'uploads').'/')) {
            return;
        }

        $fullPath = public_path($clean);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
