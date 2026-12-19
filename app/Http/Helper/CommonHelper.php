<?php

namespace App\Http\Helper;

class CommonHelper
{
    public static function basePath(): string
    {
        $path = config('filesystems.data_path', 'C:/myprojectData');

        return rtrim(str_replace('\\', '/', $path), '/');
    }

    public static function fileUpload($file, $folder, $id, $oldFile = null): ?string
    {
        if (!$file) {
            return $oldFile;
        }

        $folder = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $folder);
        $id = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $id);
        $path = self::basePath() . "/uploads/{$folder}/{$id}";

        if (!is_dir($path) && !mkdir($path, 0777, true) && !is_dir($path)) {
            throw new \RuntimeException("Could not create upload directory: {$path}");
        }

        if ($oldFile && is_file($oldFile)) {
            @unlink($oldFile);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $filename = uniqid('upload_', true) . ($extension ? ".{$extension}" : '');

        $file->move($path, $filename);

        return $path . '/' . $filename;
    }

    public static function url(?string $file, string $folder, $id): ?string
    {
        if (!$file) {
            return null;
        }

        $base = self::basePath();
        $normalizedFile = str_replace('\\', '/', $file);

        if (str_starts_with(strtolower($normalizedFile), strtolower(rtrim($base, '/') . '/'))) {
            $relative = ltrim(substr($normalizedFile, strlen(rtrim($base, '/') . '/')), '/');
        } else {
            $relative = "uploads/{$folder}/{$id}/" . basename($normalizedFile);
        }

        return route('data.file', ['path' => $relative]);
    }
}