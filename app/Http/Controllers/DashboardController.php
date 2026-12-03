<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Tenant;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRooms = Room::count();

        $availableRooms = Room::where('status', 'tersedia')->count();

        $occupiedRooms = Room::where('status', 'terisi')->count();

        $totalTenants = Tenant::count();

        $totalPayments = Payment::where('status', 'lunas')
            ->sum('amount');

        $recentPayments = Payment::with('tenant.room')
            ->latest('payment_date')
            ->take(5)
            ->get();

        // Data pemasukan bulanan tahun berjalan
        $monthlyPayments = Payment::where('status', 'lunas')
            ->whereYear('payment_date', date('Y'))
            ->selectRaw("CAST(strftime('%m', payment_date) AS INTEGER) as month, SUM(amount) as total")
            ->groupBy('month')
            ->get()
            ->keyBy('month');

        $chartLabels = [
            'Januari', 'Februari', 'Maret', 'April',
            'Mei', 'Juni', 'Juli', 'Agustus',
            'September', 'Oktober', 'November', 'Desember'
        ];

        $chartData = [];

        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = (float) ($monthlyPayments[$i]->total ?? 0);
        }

        return view('dashboard', compact(
            'totalRooms',
            'availableRooms',
            'occupiedRooms',
            'totalTenants',
            'totalPayments',
            'recentPayments',
            'chartLabels',
            'chartData'
        ));
    }
}