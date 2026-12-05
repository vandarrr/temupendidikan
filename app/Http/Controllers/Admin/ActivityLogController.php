<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ActivityLogExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    /**
     * Query riwayat aktivitas dengan filter yang digunakan bersama
     * oleh halaman index, Excel, dan PDF.
     */
    private function filteredQuery(Request $request): Builder
    {
        $query = ActivityLog::query();

        // Pencarian nama, email, dan deskripsi
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('actor_name', 'like', "%{$search}%")
                    ->orWhere('actor_email', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter jenis aktivitas
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter tanggal awal
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        // Filter tanggal akhir
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        return $query;
    }

    public function index(Request $request): View
    {
        $logs = $this->filteredQuery($request)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $actions = ActivityLog::query()
            ->select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        return view('admin.activity-logs.index', compact(
            'logs',
            'actions'
        ));
    }

    public function show(ActivityLog $activityLog): View
    {
        return view(
            'admin.activity-logs.show',
            compact('activityLog')
        );
    }

    public function exportExcel(Request $request)
    {
        $query = $this->filteredQuery($request);

        return Excel::download(
            new ActivityLogExport($query),
            'riwayat-aktivitas-' . now()->format('Y-m-d_H-i-s') . '.xlsx'
        );
    }

    public function exportPdf(Request $request)
    {
        $logs = $this->filteredQuery($request)
            ->latest()
            ->get();

        $filters = [
            'search' => $request->search,
            'action' => $request->action
                ? ucfirst(str_replace('_', ' ', $request->action))
                : null,
            'date_from' => $request->date_from,
            'date_to' => $request->date_to,
        ];

        $pdf = Pdf::loadView(
            'admin.activity-logs.pdf',
            compact('logs', 'filters')
        )->setPaper('a4', 'landscape');

        return $pdf->download(
            'riwayat-aktivitas-' . now()->format('Y-m-d_H-i-s') . '.pdf'
        );
    }
}
