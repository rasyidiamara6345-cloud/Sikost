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

        return view('dashboard', compact(
            'totalRooms',
            'availableRooms',
            'occupiedRooms',
            'totalTenants',
            'totalPayments',
            'recentPayments'
        ));
    }
}
