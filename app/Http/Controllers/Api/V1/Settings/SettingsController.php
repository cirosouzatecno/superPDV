<?php

namespace App\Http\Controllers\Api\V1\Settings;

use App\Domain\Settings\Services\SettingsService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function __construct(private readonly SettingsService $settings)
    {
    }

    public function show(Request $request): JsonResponse
    {
        $data = $request->validate([
            'key' => ['required', 'string'],
            'scope_type' => ['nullable', 'string'],
            'scope_id' => ['nullable', 'integer'],
        ]);

        $setting = $this->settings->get(
            $data['key'],
            $data['scope_type'] ?? 'global',
            $data['scope_id'] ?? null
        );

        return response()->json(['data' => $setting]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'key' => ['required', 'string'],
            'value' => ['required'],
            'scope_type' => ['nullable', 'string'],
            'scope_id' => ['nullable', 'integer'],
        ]);

        $setting = $this->settings->set(
            $data['key'],
            $data['value'],
            $data['scope_type'] ?? 'global',
            $data['scope_id'] ?? null
        );

        return response()->json(['data' => $setting]);
    }
}
