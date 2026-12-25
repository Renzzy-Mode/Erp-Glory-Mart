<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'users' => User::with(['role', 'location'])->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', Password::min(8)->mixedCase()->numbers()],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
            'location_id' => ['nullable', 'integer', 'exists:locations,id'],
            'is_blocked' => ['boolean'],
        ]);

        $adminRole = Role::where('name', 'admin_sistem')->first();
        if ($adminRole && (int) $validated['role_id'] === $adminRole->id && ! $request->user()->hasRole('admin_sistem')) {
            return response()->json(['message' => 'Hanya admin_sistem yang dapat menetapkan role admin_sistem.'], 403);
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id' => $validated['role_id'],
            'location_id' => $validated['location_id'] ?? null,
            'is_blocked' => $validated['is_blocked'] ?? false,
        ]);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'create',
            'module' => 'users',
            'description' => "Membuat user baru {$user->email}.",
        ]);

        return response()->json([
            'message' => 'User berhasil dibuat.',
            'user' => $user->load(['role', 'location']),
        ], 201);
    }

    public function update(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'role_id' => ['sometimes', 'integer', 'exists:roles,id'],
            'location_id' => ['nullable', 'integer', 'exists:locations,id'],
            'is_blocked' => ['sometimes', 'boolean'],
            'password' => ['sometimes', 'string', Password::min(8)->mixedCase()->numbers()],
        ]);

        if ($request->user()->id === $user->id && ($validated['is_blocked'] ?? false) === true) {
            return response()->json(['message' => 'Tidak dapat memblokir akun sendiri.'], 422);
        }

        if ($request->user()->id === $user->id && isset($validated['role_id']) && (int) $validated['role_id'] !== $user->role_id) {
            return response()->json(['message' => 'Tidak dapat mengubah role akun sendiri.'], 422);
        }

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->update($validated);

        if (($validated['is_blocked'] ?? false) === true) {
            $user->tokens()->delete();
        }

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'update',
            'module' => 'users',
            'description' => "Memperbarui user {$user->email}.",
        ]);

        return response()->json([
            'message' => 'User berhasil diperbarui.',
            'user' => $user->load(['role', 'location']),
        ]);
    }
}
