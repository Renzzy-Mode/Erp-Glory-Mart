<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'roles' => Role::with('permissions')->get(),
            'permissions' => Permission::all(),
        ]);
    }

    public function syncPermissions(Request $request, Role $role): JsonResponse
    {
        if ($role->name === 'admin_sistem') {
            return response()->json(['message' => 'Permissions untuk admin_sistem tidak dapat diubah.'], 422);
        }

        $validated = $request->validate([
            'permission_ids' => ['required', 'array'],
            'permission_ids.*' => ['integer', 'exists:permissions,id'],
        ]);

        $role->permissions()->sync($validated['permission_ids']);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'sync_permissions',
            'module' => 'roles',
            'description' => "Mengubah permissions untuk role {$role->name}.",
        ]);

        return response()->json([
            'message' => 'Permissions berhasil diperbarui.',
            'role' => $role->load('permissions'),
        ]);
    }
}
