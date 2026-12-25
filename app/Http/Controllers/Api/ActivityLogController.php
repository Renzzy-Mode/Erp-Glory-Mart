<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $logs = ActivityLog::with('user:id,name,email,role_id')
            ->when($request->query('module'), fn ($q, $m) => $q->where('module', $m))
            ->when($request->query('user_id'), fn ($q, $uid) => $q->where('user_id', $uid))
            ->latest('created_at')
            ->paginate(20);

        return response()->json($logs);
    }
}
