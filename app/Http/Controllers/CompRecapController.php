<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CompRecapController extends Controller
{
    public function index()
    {
        $reports = Report::with('user')
            ->latest()
            ->get();

        $totalReports     = $reports->count();
        $reportsThisMonth = $reports->filter(
            fn($r) => $r->created_at->month === now()->month
                   && $r->created_at->year  === now()->year
        )->count();
        $reportsThisYear = $reports->filter(
            fn($r) => $r->created_at->year === now()->year
        )->count();

        return view('dashboard.com-recap.index', compact(
            'reports',
            'totalReports',
            'reportsThisMonth',
            'reportsThisYear'
        ));
    }

    /**
     * AJAX search — returns partial HTML (history partial).
     */
    public function search(Request $request)
    {
        abort_unless($request->ajax(), 400);

        $q = trim($request->input('q', ''));

        $reports = Report::with('user')
            ->when($q, fn($query) => $query->where('name', 'like', '%' . $q . '%'))
            ->latest()
            ->get();

        return view('dashboard.com-recap.partials.history', compact('reports'));
    }

    public function create()
    {
        return view('dashboard.com-recap.action.word');
    }

    public function createPdf()
    {
        return view('dashboard.com-recap.action.split');
    }

    public function show(Report $report)
    {
        return view('dashboard.com-recap.show', compact('report'));
    }

    public function destroy(Report $report)
    {
        $name = $report->name;
        $report->delete();

        return redirect()->route('comp-recap.index')
            ->with('success_delete', "Laporan \"{$name}\" berhasil dihapus.");
    }
}
