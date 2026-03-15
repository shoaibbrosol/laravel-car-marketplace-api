<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ActivityLogController extends Controller
{
    use AuthorizesRequests;

    public function __construct()
    {
        // Use gate 'view-activity-logs' OR Spatie permission
        if (method_exists($this, 'middleware')) {
            //$this->middleware('can:view-activity-logs');
        }
    }

    // Blade view
    public function index(Request $request)
    {
        $query = Activity::query();

        if ($request->filled('log_name')) {
            $query->where('log_name', $request->log_name);
        }
        if ($request->filled('method')) {
            $query->where('properties->method', $request->method);
        }
        if ($request->filled('route')) {
            $query->where('properties->route', 'like', "%{$request->route}%");
        }
        if ($request->filled('status')) {
            $query->where('properties->status', (int)$request->status);
        }
        if ($request->filled('user_id')) {
            $query->where('causer_id', $request->user_id);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->latest()->paginate(30)->withQueryString();

        return view('admin.activity.index', compact('logs'));
    }

    // JSON API (for AJAX)
    public function api(Request $request)
    {
        // same filters as above
        $query = Activity::query();

        if ($request->filled('method')) {
            $query->where('properties->method', $request->method);
        }
        if ($request->filled('route')) {
            $query->where('properties->route', 'like', "%{$request->route}%");
        }
        if ($request->filled('status')) {
            $query->where('properties->status', (int)$request->status);
        }

        $logs = $query->latest()->paginate(30);

        return response()->json($logs);
    }

    // CSV Export (respect filters)
    public function exportCsv(Request $request)
    {
        $fileName = 'activity_logs_' . now()->format('Y-m-d_H-i') . '.csv';

        $query = Activity::query();

        if ($request->filled('method')) {
            $query->where('properties->method', $request->method);
        }
        if ($request->filled('route')) {
            $query->where('properties->route', 'like', "%{$request->route}%");
        }
        if ($request->filled('status')) {
            $query->where('properties->status', (int)$request->status);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $activities = $query->orderBy('created_at','desc')->get();

        $response = new StreamedResponse(function () use ($activities) {
            $handle = fopen('php://output', 'w');
            // Header
            fputcsv($handle, ['ID','Log','Description','User ID','Method','Route','Status','IP','Created At']);

            foreach ($activities as $a) {
                $props = $a->properties->toArray();
                fputcsv($handle, [
                    $a->id,
                    $a->log_name,
                    $a->description,
                    $a->causer_id,
                    $props['method'] ?? null,
                    $props['route'] ?? null,
                    $props['status'] ?? null,
                    $props['ip'] ?? null,
                    $a->created_at,
                ]);
            }

            fclose($handle);
        });

        $response->headers->set('Content-Type','text/csv');
        $response->headers->set('Content-Disposition','attachment; filename='.$fileName);

        return $response;
    }

    // Optional: show full JSON for a single activity
    public function show(Activity $activity)
    {
        // $this->authorize('view', $activity); // optional policy
        return view('admin.activity.show', compact('activity'));
    }
}
