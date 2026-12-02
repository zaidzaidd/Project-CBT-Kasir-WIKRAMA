<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Default application settings.
     *
     * @return array<string, string>
     */
    public static function defaults(): array
    {
        return [
            'nama_toko' => 'Kasir Pemasaran',
            'nama_sekolah' => 'SMK Wikrama Bogor',
            'pajak_persen' => '0',
            'ambang_stok_menipis' => '5',
            'struk_footer' => 'Terima kasih telah berbelanja di Unit Produksi Pemasaran SMK Wikrama Bogor!',
        ];
    }

    /**
     * Get all settings merged with defaults.
     *
     * @return array<string, string>
     */
    public static function allMapped(): array
    {
        $stored = static::query()->pluck('value', 'key')->toArray();

        return array_merge(static::defaults(), array_map(fn ($v) => (string) ($v ?? ''), $stored));
    }

    /**
     * Get a single setting value with fallback to defaults.
     */
    public static function getValue(string $key, ?string $default = null): ?string
    {
        $defaults = static::defaults();
        $fallback = $default ?? ($defaults[$key] ?? null);

        $record = static::query()->where('key', $key)->first();

        return $record?->value ?? $fallback;
    }

    /**
     * Persist a setting value by key.
     */
    public static function setValue(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value ?? ''],
        );
    }
}
