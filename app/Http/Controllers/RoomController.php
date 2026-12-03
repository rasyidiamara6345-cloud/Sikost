<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    // Menampilkan semua data kamar
    public function index(Request $request)
    {
        $search = $request->input('search');

        $rooms = Room::when($search, function ($query, $search) {
            $query->where('room_number', 'like', "%{$search}%");
        })
        ->latest()
        ->get();

        return view('rooms.index', compact('rooms', 'search'));
    }

    // Menampilkan halaman tambah kamar
    public function create()
    {
        return view('rooms.create');
    }

    // Menyimpan kamar baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_number' => 'required|string|max:255|unique:rooms,room_number',
            'price' => 'required|numeric|min:0',
            'facilities' => 'nullable|string',
        ]);

        // Kamar baru otomatis tersedia
        $validated['status'] = 'tersedia';

        Room::create($validated);

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Data kamar berhasil ditambahkan.');
    }

    // Menampilkan detail kamar
    public function show(Room $room)
    {
        return view('rooms.show', compact('room'));
    }

    // Menampilkan halaman edit kamar
    public function edit(Room $room)
    {
        return view('rooms.edit', compact('room'));
    }

    // Memperbarui data kamar
    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'room_number' => 'required|string|max:255|unique:rooms,room_number,' . $room->id,
            'price' => 'required|numeric|min:0',
            'facilities' => 'nullable|string',
        ]);

        // Status ditentukan berdasarkan keberadaan penghuni
        $validated['status'] = Tenant::where('room_id', $room->id)->exists()
            ? 'terisi'
            : 'tersedia';

        $room->update($validated);

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    // Menghapus data kamar
    public function destroy(Room $room)
    {
        // Kamar yang masih memiliki penghuni tidak boleh dihapus
        if (Tenant::where('room_id', $room->id)->exists()) {
            return redirect()
                ->route('rooms.index')
                ->with('error', 'Kamar tidak dapat dihapus karena masih memiliki penghuni.');
        }

        $room->delete();

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Data kamar berhasil dihapus.');
    }
}
