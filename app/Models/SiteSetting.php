<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    protected $fillable = [
        'key',
        'group',
        'label',
        'type',
        'value_id',
        'value_en',
    ];

    protected static ?array $memoryCache = null;

    public static function clearCache(): void
    {
        self::$memoryCache = null;
        Cache::forget('site_settings_all');
    }

    public static function allCached(): array
    {
        if (self::$memoryCache !== null) {
            return self::$memoryCache;
        }

        try {
            if (!Schema::hasTable('site_settings')) {
                return [];
            }

            self::$memoryCache = Cache::remember('site_settings_all', 300, function () {
                return self::all()->keyBy('key')->map(function ($item) {
                    return [
                        'value_id' => $item->value_id,
                        'value_en' => $item->value_en,
                        'type' => $item->type,
                        'group' => $item->group,
                    ];
                })->toArray();
            });
        } catch (\Throwable $e) {
            self::$memoryCache = [];
        }

        return self::$memoryCache;
    }

    public static function getValue(string $key, $default = null, ?string $locale = null)
    {
        $all = self::allCached();
        if (!isset($all[$key])) {
            return $default;
        }

        $locale = $locale ?: app()->getLocale();
        $entry = $all[$key];

        if ($locale === 'en' && !empty($entry['value_en'])) {
            return $entry['value_en'];
        }

        if ($entry['value_id'] !== null && $entry['value_id'] !== '') {
            return $entry['value_id'];
        }

        return $default;
    }

    public static function setValue(string $key, $valueId, $valueEn = null, array $meta = []): self
    {
        $record = self::updateOrCreate(
            ['key' => $key],
            array_filter([
                'value_id' => $valueId,
                'value_en' => $valueEn,
                'group' => $meta['group'] ?? null,
                'label' => $meta['label'] ?? null,
                'type' => $meta['type'] ?? null,
            ], fn ($v) => $v !== null)
        );

        self::clearCache();
        return $record;
    }
}
