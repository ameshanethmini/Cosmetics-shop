<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class Brand extends Model
{
    protected $fillable = ['name', 'slug', 'logo', 'sort_order', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /** Supported logo extensions in brandhome folder */
    private static array $logoExtensions = ['png', 'jpg', 'jpeg', 'gif', 'webp'];

    /**
     * Logo path: DB logo, or images/brandhome – tries slug/name with png,jpg,jpeg,gif,webp, then scans folder and fuzzy-matches filename.
     */
    public function getLogoPathAttribute(): string
    {
        if ($this->logo && File::exists(public_path($this->logo))) {
            return $this->logo;
        }
        $basePath = public_path('images/brandhome');
        $baseUrl = 'images/brandhome';

        // 1) Exact: slug or name (dash) with each extension
        $nameSlug = preg_replace('/[^a-z0-9\-_]/i', '-', trim($this->name));
        foreach (['slug' => $this->slug, 'name' => $nameSlug] as $value) {
            foreach (self::$logoExtensions as $ext) {
                $path = $basePath . '/' . $value . '.' . $ext;
                if (File::exists($path)) {
                    return $baseUrl . '/' . $value . '.' . $ext;
                }
            }
        }

        // 2) Exact: name with space (e.g. "St Ives.png")
        foreach (self::$logoExtensions as $ext) {
            $path = $basePath . '/' . trim($this->name) . '.' . $ext;
            if (File::exists($path)) {
                return $baseUrl . '/' . basename($path);
            }
        }

        // 3) Scan folder and fuzzy-match filename to slug/name (handles "st lves.png" vs "St Ives")
        if (File::isDirectory($basePath)) {
            $slugNorm = str_replace('-', '', strtolower($this->slug));
            $nameNorm = str_replace([' ', '-', '_'], '', strtolower($this->name));
            $bestMatch = null;
            $bestScore = 0;

            foreach (self::$logoExtensions as $ext) {
                $glob = $basePath . '/*.' . $ext;
                foreach (glob($glob) ?: [] as $path) {
                    $fileBase = pathinfo($path, PATHINFO_FILENAME);
                    $fileNorm = str_replace([' ', '-', '_'], '', strtolower($fileBase));
                    if ($fileNorm === $slugNorm || $fileNorm === $nameNorm) {
                        return $baseUrl . '/' . basename($path);
                    }
                    $s1 = similar_text($fileNorm, $slugNorm, $p1);
                    $s2 = similar_text($fileNorm, $nameNorm, $p2);
                    $score = max($p1, $p2);
                    if ($score >= 70 && $score > $bestScore) {
                        $bestScore = $score;
                        $bestMatch = $baseUrl . '/' . basename($path);
                    }
                }
            }
            if ($bestMatch !== null) {
                return $bestMatch;
            }
        }

        return $baseUrl . '/' . $this->slug . '.png';
    }
}
