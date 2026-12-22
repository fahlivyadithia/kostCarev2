<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Service;
use App\Models\StudentAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountController extends Controller
{
    public function favorites()
    {
        $favorites = Favorite::with('service')
            ->where('user_id', auth()->id())
            ->whereHas('service', fn ($query) => $query->where('status', true))
            ->latest()
            ->paginate(12);

        return view('mahasiswa.favorites.index', compact('favorites'));
    }

    public function storeFavorite(Service $service)
    {
        abort_unless($service->status, 404);

        Favorite::firstOrCreate([
            'user_id' => auth()->id(),
            'service_id' => $service->id,
        ]);

        return redirect()->route('mahasiswa.services.show', $service)
            ->with('success', 'Layanan ditambahkan ke favorit.');
    }

    public function destroyFavorite(Service $service)
    {
        Favorite::where('user_id', auth()->id())
            ->where('service_id', $service->id)
            ->firstOrFail()
            ->delete();

        return redirect()->route('mahasiswa.favorites.index')
            ->with('success', 'Layanan dihapus dari favorit.');
    }

    public function addresses()
    {
        $addresses = StudentAddress::where('user_id', auth()->id())
            ->orderByDesc('is_primary')
            ->latest()
            ->get();

        return view('mahasiswa.addresses.index', compact('addresses'));
    }

    public function storeAddress(Request $request)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:80'],
            'address' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'is_primary' => ['sometimes', 'boolean'],
        ]);
        $userId = $request->user()->id;

        DB::transaction(function () use ($data, $userId) {
            $isFirstAddress = ! StudentAddress::where('user_id', $userId)->exists();
            $isPrimary = ($data['is_primary'] ?? false) || $isFirstAddress;

            if ($isPrimary) {
                StudentAddress::where('user_id', $userId)->update(['is_primary' => false]);
            }

            StudentAddress::create([
                ...$data,
                'user_id' => $userId,
                'is_primary' => $isPrimary,
            ]);
        });

        return redirect()->route('mahasiswa.addresses.index')
            ->with('success', 'Alamat berhasil disimpan.');
    }

    public function updateAddress(Request $request, StudentAddress $address)
    {
        $address = StudentAddress::where('user_id', $request->user()->id)
            ->findOrFail($address->id);
        $data = $request->validate([
            'label' => ['required', 'string', 'max:80'],
            'address' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'is_primary' => ['sometimes', 'boolean'],
        ]);
        $data['is_primary'] = $request->boolean('is_primary');

        DB::transaction(function () use ($address, $data) {
            if ($data['is_primary']) {
                StudentAddress::where('user_id', $address->user_id)
                    ->whereKeyNot($address->id)
                    ->update(['is_primary' => false]);
            }

            $address->update($data);

            if (! StudentAddress::where('user_id', $address->user_id)->where('is_primary', true)->exists()) {
                StudentAddress::whereKey($address->id)->update(['is_primary' => true]);
            }
        });

        return redirect()->route('mahasiswa.addresses.index')
            ->with('success', 'Alamat berhasil diperbarui.');
    }

    public function destroyAddress(Request $request, StudentAddress $address)
    {
        $address = StudentAddress::where('user_id', $request->user()->id)
            ->findOrFail($address->id);
        $userId = $address->user_id;
        $wasPrimary = $address->is_primary;

        DB::transaction(function () use ($address, $userId, $wasPrimary) {
            $address->delete();

            if ($wasPrimary) {
                $nextPrimary = StudentAddress::where('user_id', $userId)->oldest()->first();
                $nextPrimary?->update(['is_primary' => true]);
            }
        });

        return redirect()->route('mahasiswa.addresses.index')
            ->with('success', 'Alamat berhasil dihapus.');
    }
}
