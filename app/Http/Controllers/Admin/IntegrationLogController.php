<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IntegrationLog;
use Illuminate\Http\Request;

class IntegrationLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = IntegrationLog::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('entity_type'), fn ($q) => $q->where('entity_type', $request->entity_type))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.integration.index', compact('logs'));
    }
}
