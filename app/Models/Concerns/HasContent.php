<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;

trait HasContent
{
    /** Ekstensi gambar yang dikenali, berurutan berdasarkan prioritas. */
    protected static array $imageExtensions = ['jpg', 'jpeg', 'png', 'webp', 'JPG', 'JPEG', 'PNG', 'WEBP'];

    public function getImageUrlAttribute(): ?string
    {
        // 1) Foto yang diunggah lewat panel admin.
        if ($this->image) {
            return Storage::disk('public')->url($this->image);
        }

        // 2) Foto bawaan di public/images/<tabel>/.
        $dir = 'images/'.$this->getTable();

        // 2a) Nama file persis sama dengan slug.
        foreach (static::$imageExtensions as $ext) {
            if (is_file(public_path("$dir/{$this->slug}.$ext"))) {
                return asset("$dir/{$this->slug}.$ext");
            }
        }

        // 2b) Cadangan: cocokkan nama file yang "mirip" slug (abaikan spasi, tanda hubung,
        //     huruf besar/kecil, dan akhiran seperti "-contoh" / "-gayo").
        $file = $this->findSimilarImage($dir);

        return $file ? asset($dir.'/'.rawurlencode($file)) : null;
    }

    protected function findSimilarImage(string $dir): ?string
    {
        static $cache = [];

        if (! isset($cache[$dir])) {
            $cache[$dir] = [];
            $files = glob(public_path($dir).'/*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) ?: [];
            foreach ($files as $path) {
                $name = basename($path);
                $cache[$dir][$name] = static::normalizeName(pathinfo($name, PATHINFO_FILENAME));
            }
        }

        $target = static::normalizeName((string) $this->slug);
        if ($target === '') {
            return null;
        }

        // Sama persis setelah dinormalisasi.
        foreach ($cache[$dir] as $name => $norm) {
            if ($norm === $target) {
                return $name;
            }
        }

        // Salah satu diawali oleh yang lain (mis. "pantanterong" vs "pantanterronggayo").
        foreach ($cache[$dir] as $name => $norm) {
            if (strlen($norm) >= 6 && (str_starts_with($norm, $target) || str_starts_with($target, $norm))) {
                return $name;
            }
        }

        return null;
    }

    protected static function normalizeName(string $value): string
    {
        return preg_replace('/[^a-z0-9]/', '', strtolower($value)) ?? '';
    }

    public function scopeSearch($query, ?string $term)
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function ($w) use ($term) {
            foreach (static::$searchable as $col) {
                $w->orWhere($col, 'like', "%{$term}%");
            }
        });
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}
