<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'locale',
    'key',
    'value'
])]
class Translation extends Model
{
    use HasFactory;

    // Cache-like static array to avoid duplicate queries within the same request
    protected static $cachedTranslations = [];

    public static function trans($key, $default = null)
    {
        $locale = app()->getLocale();
        
        // Initialize cache for current locale if empty
        if (!isset(self::$cachedTranslations[$locale])) {
            self::$cachedTranslations[$locale] = self::where('locale', $locale)
                ->pluck('value', 'key')
                ->all();
        }

        if (array_key_exists($key, self::$cachedTranslations[$locale]) && self::$cachedTranslations[$locale][$key] !== null) {
            return self::$cachedTranslations[$locale][$key];
        }

        return $default ?? $key;
    }
}
