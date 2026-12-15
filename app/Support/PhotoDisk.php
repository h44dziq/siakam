<?php

namespace App\Support;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;

/**
 * Disk penyimpanan foto bukti laporan.
 *
 * Dipisahkan dari disk default agar pengembangan lokal memakai disk "local",
 * sedangkan produksi memakai object storage (Cloudflare R2) tanpa mengubah
 * cache, log, atau file framework lainnya.
 */
class PhotoDisk
{
    public static function name(): string
    {
        return config('filesystems.photo_disk', 'local');
    }

    public static function disk(): Filesystem
    {
        return Storage::disk(self::name());
    }
}
