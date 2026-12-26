<?php

namespace App\Support;

use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;

/** Satu file guide book (PDF) yang disimpan privat, tidak bisa diakses lewat URL langsung. */
final class Guidebook
{
    public const PATH = 'guidebook/guidebook.pdf';

    public static function disk(): FilesystemAdapter
    {
        return Storage::disk('local');
    }

    public static function exists(): bool
    {
        return self::disk()->exists(self::PATH);
    }
}