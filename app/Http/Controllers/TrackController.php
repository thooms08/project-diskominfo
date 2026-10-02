<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TrackController extends Controller
{
    /** Halaman utama track. */
    public function index(Request $request)
    {
        return view('dashboard.track.index');
    }

    /** Partial list activity (dipanggil via AJAX). */
    public function list(Request $request)
    {
        $query = ActivityLog::with('user')->latest();

        // Filter rentang tanggal
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', Carbon::parse($request->from)->startOfDay());
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', Carbon::parse($request->to)->endOfDay());
        }

        // Filter jenis dokumen
        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('document_type', $request->type);
        }

        // Filter aksi
        if ($request->filled('action') && $request->action !== 'all') {
            $query->where('action', $request->action);
        }

        $logs = $query->paginate(25)->withQueryString();

        if ($request->ajax() || $request->wantsJson()) {
            return view('dashboard.track.partials.list', compact('logs'));
        }

        return view('dashboard.track.partials.list', compact('logs'));
    }
}
