<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\DetailingReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(
        private readonly DetailingReportService $reportService
    ) {}

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ], [
            'start_date.date' => 'Format tanggal mulai tidak valid.',
            'end_date.date' => 'Format tanggal akhir tidak valid.',
            'end_date.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal mulai.',
        ]);

        $startDate = isset($validated['start_date'])
            ? Carbon::parse($validated['start_date'])
            : now()->startOfMonth();

        $endDate = isset($validated['end_date'])
            ? Carbon::parse($validated['end_date'])
            : now();

        if ($startDate->gt($endDate)) {
            if (!isset($validated['start_date']) && isset($validated['end_date'])) {
                $startDate = $endDate->copy()->startOfMonth();
            } else {
                $endDate = $startDate->copy();
            }
        }

        $summary = $this->reportService->generateSummary($startDate, $endDate);

        return view('reports.index', [
            'startDate' => $startDate->toDateString(),
            'endDate' => $endDate->toDateString(),
            'summary' => $summary,
        ]);
    }
}
