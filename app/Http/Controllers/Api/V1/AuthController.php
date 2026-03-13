<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['nullable', 'email'],
            'username' => ['nullable', 'string'],
            'password' => ['nullable', 'string'],
            'pin' => ['nullable', 'string'],
        ]);

        $user = User::query()
            ->when($data['email'] ?? null, fn ($q) => $q->where('email', $data['email']))
            ->when($data['username'] ?? null, fn ($q) => $q->where('username', $data['username']))
            ->first();

        if (!$user || !$user->is_active) {
            return response()->json(['message' => 'Invalid credentials.'], 401);
        }

        $passwordOk = isset($data['password']) && Hash::check($data['password'], $user->password);
        $pinOk = isset($data['pin']) && $user->pin && Hash::check($data['pin'], $user->pin);

        if (!$passwordOk && !$pinOk) {
            return response()->json(['message' => 'Invalid credentials.'], 401);
        }

        $user->forceFill(['last_login_at' => now()])->save();

        $token = $user->createToken('pos-terminal');

        return response()->json([
            'token' => $token->plainTextToken,
            'user' => $user->only(['id', 'name', 'email', 'username']),
        ]);
    }

    public function supervisorOverride(Request $request): JsonResponse
    {
        $data = $request->validate([
            'supervisor_id' => ['required', 'integer'],
            'pin' => ['required', 'string'],
            'reason' => ['nullable', 'string'],
        ]);

        $supervisor = User::query()->find($data['supervisor_id']);

        if (!$supervisor || !$supervisor->is_active) {
            return response()->json(['message' => 'Supervisor not found.'], 404);
        }

        if (!$supervisor->pin || !Hash::check($data['pin'], $supervisor->pin)) {
            return response()->json(['message' => 'Invalid supervisor PIN.'], 401);
        }

        AuditLog::create([
            'user_id' => $supervisor->id,
            'store_id' => $request->attributes->get('store_id'),
            'action' => 'supervisor_override',
            'target_type' => 'pos',
            'target_id' => $request->attributes->get('terminal_uuid'),
            'context' => ['reason' => $data['reason'] ?? null],
            'created_at' => now(),
        ]);

        return response()->json(['status' => 'ok']);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()?->currentAccessToken()?->delete();

        return response()->json(['status' => 'ok']);
    }
}
