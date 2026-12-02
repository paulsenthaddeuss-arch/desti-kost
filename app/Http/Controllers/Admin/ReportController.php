<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $year = (int) $request->input('year', now()->year);

        $verifiedPayments = Payment::with(['user', 'application.room'])
            ->where('status', Payment::STATUS_VERIFIED)
            ->whereYear('verified_at', $year)
            ->orderByDesc('verified_at')
            ->get();

        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $monthlySummary = collect(range(1, 12))->map(function (int $month) use ($verifiedPayments, $monthNames): array {
            $items = $verifiedPayments->filter(fn (Payment $p) => (int) $p->verified_at?->month === $month);

            return [
                'month' => $month,
                'name' => $monthNames[$month],
                'transactions' => $items->count(),
                'total' => (float) $items->sum('amount'),
            ];
        });

        $totalYearRevenue = (float) $verifiedPayments->sum('amount');
        $activeRentalsCount = Rental::where('status', Rental::STATUS_ACTIVE)->count();

        return view('admin.reports.index', compact(
            'monthlySummary',
            'verifiedPayments',
            'year',
            'totalYearRevenue',
            'activeRentalsCount'
        ));
    }
}
