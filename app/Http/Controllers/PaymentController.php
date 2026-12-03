<?php


namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Tenant;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
   public function index(Request $request)
{
    $search = $request->input('search');
    $status = $request->input('status');

    $payments = Payment::with('tenant.room')
        ->when($search, function ($query, $search) {
            $query->whereHas('tenant', function ($tenantQuery) use ($search) {
                $tenantQuery->where('name', 'like', "%{$search}%");
            });
        })
        ->when($status, function ($query, $status) {
            $query->where('status', $status);
        })
        ->latest('payment_date')
        ->get();

    return view('payments.index', compact(
        'payments',
        'search',
        'status'
    ));
}
    public function create()
    {
        $tenants = Tenant::with('room')->latest()->get();

        return view('payments.create', compact('tenants'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'month' => 'required|string|max:20',
            'status' => 'required|in:lunas,belum_lunas',
        ]);

        Payment::create($validated);

        return redirect()
            ->route('payments.index')
            ->with('success', 'Pembayaran berhasil ditambahkan.');
    }

    public function show(Payment $payment)
    {
        $payment->load('tenant.room');

        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $tenants = Tenant::with('room')->latest()->get();

        return view('payments.edit', compact('payment', 'tenants'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'month' => 'required|string|max:20',
            'status' => 'required|in:lunas,belum_lunas',
        ]);

        $payment->update($validated);

        return redirect()
            ->route('payments.index')
            ->with('success', 'Data pembayaran berhasil diperbarui.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()
            ->route('payments.index')
            ->with('success', 'Data pembayaran berhasil dihapus.');
    }
}
