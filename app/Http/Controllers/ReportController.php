<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;

use App\Models\Payment;
use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Http\Request;

class ReportController extends Controller


{
    public function pdf(Request $request)
{
    $month = $request->input('month', date('m'));
    $year = $request->input('year', date('Y'));

    $payments = Payment::with('tenant.room')
        ->whereMonth('payment_date', $month)
        ->whereYear('payment_date', $year)
        ->latest('payment_date')
        ->get();

    $totalIncome = $payments->where('status', 'lunas')->sum('amount');

    $pdf = Pdf::loadView('reports.pdf', compact(
        'payments',
        'totalIncome',
        'month',
        'year'
    ));

    return $pdf->download('Laporan-SiKost-'.$month.'-'.$year.'.pdf');
}
    public function index(Request $request)
    {
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));

        $payments = Payment::with('tenant.room')
            ->whereMonth('payment_date', $month)
            ->whereYear('payment_date', $year)
            ->latest('payment_date')
            ->get();

        $totalIncome = $payments
            ->where('status', 'lunas')
            ->sum('amount');

        $totalPaid = $payments
            ->where('status', 'lunas')
            ->count();

        $totalUnpaid = $payments
            ->where('status', 'belum_lunas')
            ->count();

        $totalRooms = Room::count();
        $occupiedRooms = Room::where('status', 'terisi')->count();
        $availableRooms = Room::where('status', 'tersedia')->count();
        $totalTenants = Tenant::count();

        return view('reports.index', compact(
            'payments',
            'totalIncome',
            'totalPaid',
            'totalUnpaid',
            'totalRooms',
            'occupiedRooms',
            'availableRooms',
            'totalTenants',
            'month',
            'year'
        ));
    }
}