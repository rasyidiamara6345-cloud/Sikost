<?php


namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Room;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    // Menampilkan daftar penyewa
   public function index(Request $request)
{
    $search = $request->input('search');

    $tenants = Tenant::with('room')
        ->when($search, function ($query, $search) {
            $query->where('name', 'like', "%{$search}%");
        })
        ->latest()
        ->get();

    return view('tenants.index', compact('tenants', 'search'));
}

    // Form tambah penyewa
    public function create()
    {
        $rooms = Room::where('status', 'tersedia')->get();

        return view('tenants.create', compact('rooms'));
    }

    // Menyimpan data penyewa
    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'start_date' => 'required|date',
        ]);

        $room = Room::findOrFail($validated['room_id']);

        if ($room->status !== 'tersedia') {
            return back()
                ->withInput()
                ->withErrors(['room_id' => 'Kamar tersebut sudah terisi.']);
        }

        $tenant = Tenant::create($validated);

        $room->update([
            'status' => 'terisi',
        ]);

        return redirect()
            ->route('tenants.index')
            ->with('success', 'Data penyewa berhasil ditambahkan.');
    }

    // Detail penyewa
    public function show(Tenant $tenant)
    {
        $tenant->load('room', 'payments');

        return view('tenants.show', compact('tenant'));
    }

    // Form edit penyewa
    public function edit(Tenant $tenant)
    {
        $rooms = Room::where('status', 'tersedia')
            ->orWhere('id', $tenant->room_id)
            ->get();

        return view('tenants.edit', compact('tenant', 'rooms'));
    }

    // Memperbarui data penyewa
    public function update(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'start_date' => 'required|date',
        ]);

        $newRoom = Room::findOrFail($validated['room_id']);

        if (
            $newRoom->id != $tenant->room_id &&
            $newRoom->status !== 'tersedia'
        ) {
            return back()
                ->withInput()
                ->withErrors(['room_id' => 'Kamar tersebut sudah terisi.']);
        }

        $oldRoom = Room::findOrFail($tenant->room_id);

        $tenant->update($validated);

        if ($oldRoom->id != $newRoom->id) {
            $oldRoom->update(['status' => 'tersedia']);
            $newRoom->update(['status' => 'terisi']);
        }

        return redirect()
            ->route('tenants.index')
            ->with('success', 'Data penyewa berhasil diperbarui.');
    }

   public function destroy(Tenant $tenant)
{
    // Periksa apakah penghuni memiliki riwayat pembayaran
    if ($tenant->payments()->exists()) {
        return redirect()
            ->route('tenants.index')
            ->with('error', 'Penghuni tidak dapat dihapus karena masih memiliki riwayat pembayaran.');
    }

    // Ambil data kamar
    $room = Room::findOrFail($tenant->room_id);

    // Hapus data penghuni
    $tenant->delete();

    // Ubah status kamar menjadi tersedia
    $room->update([
        'status' => 'tersedia',
    ]);

    return redirect()
        ->route('tenants.index')
        ->with('success', 'Data penyewa berhasil dihapus.');
}
}
