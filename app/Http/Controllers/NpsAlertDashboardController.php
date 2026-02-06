<?php

namespace App\Http\Controllers;

use App\Models\NpsAlert;
use Illuminate\Http\Request;
use Inertia\Inertia;

class NpsAlertDashboardController extends Controller
{
    public function index(Request $request)
    {
        // These are query-string filters like:
        // /dashboard/nps-alerts?park=cane&status=publish&q=closure
        $filters = [
            'q'      => $request->string('q')->toString(),
            'park'   => $request->string('park')->toString(),
            'status' => $request->string('status')->toString(),
            'public' => $request->string('public')->toString(), // "1" | "0" | ""
            'sort'   => $request->string('sort')->toString(),   // "last_indexed_at" | "updated_at"
            'dir'    => $request->string('dir')->toString(),    // "asc" | "desc"
        ];

        $query = NpsAlert::query();

        // Search (title + description)
        if ($filters['q']) {
            $q = $filters['q'];
            $query->where(function ($w) use ($q) {
                $w->where('title', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            });
        }

        // Park filter
        if ($filters['park']) {
            $query->where('park_code', $filters['park']);
        }

        // Status filter (your enum string in DB, e.g. "publish", "draft", etc.)
        if ($filters['status']) {
            $query->where('wp_status', $filters['status']);
        }

        // “Public on WP?” convenience filter
        // (adjust if your definition differs)
        if ($filters['public'] === '1') {
            $query->where('wp_status', 'publish');
        } elseif ($filters['public'] === '0') {
            $query->where(function ($w) {
                $w->whereNull('wp_status')->orWhere('wp_status', '!=', 'publish');
            });
        }

        // Sorting
        $sort = in_array($filters['sort'], ['last_indexed_at', 'updated_at', 'created_at'], true)
            ? $filters['sort']
            : 'last_indexed_at';

        $dir = $filters['dir'] === 'asc' ? 'asc' : 'desc';

        $alerts = $query
            ->orderBy($sort, $dir)
            ->paginate(25)
            ->withQueryString(); // keeps filters when paging

        // Optional: build dropdown values from DB
        $parkCodes = NpsAlert::query()
            ->select('park_code')
            ->whereNotNull('park_code')
            ->distinct()
            ->orderBy('park_code')
            ->pluck('park_code');

        $wpStatuses = NpsAlert::query()
            ->select('wp_status')
            ->whereNotNull('wp_status')
            ->distinct()
            ->orderBy('wp_status')
            ->pluck('wp_status');

        return Inertia::render('Dashboard/NpsAlerts/Index', [
            'alerts' => $alerts,
            'filters' => $filters,
            'parkCodes' => $parkCodes,
            'wpStatuses' => $wpStatuses,
        ]);
    }
}
