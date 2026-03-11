<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::query()->with('user')->latest();

        // 🔍 Filtres
        if ($request->action) {
            $query->where('action', $request->action);
        }

        if ($request->table_name) {
            $query->where('table_name', $request->table_name);
        }

        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->date_start && $request->date_end) {
            $query->whereBetween('created_at', [
                $request->date_start . " 00:00:00",
                $request->date_end . " 23:59:59"
            ]);
        }

        return Inertia::render('Auth/Historique/Index', [
            'logs' => $query->paginate(20)->withQueryString(),
            'filters' => $request->only(['action', 'table_name', 'user_id', 'date_start', 'date_end']),
            'users' => User::select('id', 'nom', 'email')->isDna()->get(),
            'actions' => ActivityLog::select('action')->distinct()->get()->pluck('action'),
            'tables' => ActivityLog::select('table_name')->distinct()->get()->pluck('table_name'),
        ]);
    }
}
