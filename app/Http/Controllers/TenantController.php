<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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

        DB::transaction(function () use ($validated) {
            $room = Room::whereKey($validated['room_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan kamar belum memiliki penghuni
            if (Tenant::where('room_id', $room->id)->exists()) {
                throw ValidationException::withMessages([
                    'room_id' => 'Kamar tersebut sudah memiliki penghuni.',
                ]);
            }

            Tenant::create($validated);

            $this->syncRoomStatus($room);
        });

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

        DB::transaction(function () use ($validated, $tenant) {
            $currentTenant = Tenant::whereKey($tenant->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldRoom = Room::whereKey($currentTenant->room_id)
                ->lockForUpdate()
                ->firstOrFail();

            $newRoom = Room::whereKey($validated['room_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Periksa apakah kamar tujuan sudah memiliki penghuni lain
            if (
                $newRoom->id != $oldRoom->id &&
                Tenant::where('room_id', $newRoom->id)
                    ->where('id', '!=', $currentTenant->id)
                    ->exists()
            ) {
                throw ValidationException::withMessages([
                    'room_id' => 'Kamar tersebut sudah memiliki penghuni.',
                ]);
            }

            $currentTenant->update($validated);

            // Perbarui status kamar lama dan kamar baru
            $this->syncRoomStatus($oldRoom);
            $this->syncRoomStatus($newRoom);
        });

        return redirect()
            ->route('tenants.index')
            ->with('success', 'Data penyewa berhasil diperbarui.');
    }

    // Menghapus data penyewa
    public function destroy(Tenant $tenant)
    {
        // Periksa riwayat pembayaran
        if ($tenant->payments()->exists()) {
            return redirect()
                ->route('tenants.index')
                ->with('error', 'Penghuni tidak dapat dihapus karena masih memiliki riwayat pembayaran.');
        }

        DB::transaction(function () use ($tenant) {
            $currentTenant = Tenant::whereKey($tenant->id)
                ->lockForUpdate()
                ->firstOrFail();

            $room = Room::whereKey($currentTenant->room_id)
                ->lockForUpdate()
                ->firstOrFail();

            $currentTenant->delete();

            // Status kamar dihitung ulang setelah penghuni dihapus
            $this->syncRoomStatus($room);
        });

        return redirect()
            ->route('tenants.index')
            ->with('success', 'Data penyewa berhasil dihapus.');
    }

    // Menyesuaikan status kamar berdasarkan data penghuni
    private function syncRoomStatus(Room $room)
    {
        $room->update([
            'status' => Tenant::where('room_id', $room->id)->exists()
                ? 'terisi'
                : 'tersedia',
        ]);
    }
}
