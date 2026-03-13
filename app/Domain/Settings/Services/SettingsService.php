<?php

namespace App\Domain\Settings\Services;

use App\Models\Setting;

class SettingsService
{
    public function get(string $key, string $scopeType = 'global', ?int $scopeId = null): ?Setting
    {
        return Setting::query()
            ->where('scope_type', $scopeType)
            ->where('scope_id', $scopeId)
            ->where('key', $key)
            ->first();
    }

    public function set(string $key, $value, string $scopeType = 'global', ?int $scopeId = null): Setting
    {
        return Setting::updateOrCreate(
            [
                'scope_type' => $scopeType,
                'scope_id' => $scopeId,
                'key' => $key,
            ],
            [
                'value' => $value,
                'value_type' => gettype($value),
            ]
        );
    }
}
