<?php

namespace App\Http\Controllers\Api\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\StudentAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    public function index(Request $request)
    {
        $addresses = StudentAddress::where('user_id', $request->user()->id)
            ->orderByDesc('is_primary')
            ->latest()
            ->get();

        return response()->json(['data' => $addresses]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:80'],
            'address' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'is_primary' => ['sometimes', 'boolean'],
        ]);

        $address = DB::transaction(function () use ($request, $data) {
            if ($data['is_primary'] ?? false) {
                StudentAddress::where('user_id', $request->user()->id)
                    ->update(['is_primary' => false]);
            }

            return StudentAddress::create([
                ...$data,
                'user_id' => $request->user()->id,
            ]);
        });

        return response()->json(['data' => $address], 201);
    }

    public function show(Request $request, StudentAddress $address)
    {
        $this->authorizeOwner($request, $address);

        return response()->json(['data' => $address]);
    }

    public function update(Request $request, StudentAddress $address)
    {
        $this->authorizeOwner($request, $address);
        $required = $request->isMethod('put') ? 'required' : 'sometimes';
        $data = $request->validate([
            'label' => [$required, 'string', 'max:80'],
            'address' => [$required, 'string', 'max:1000'],
            'notes' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'is_primary' => ['sometimes', 'boolean'],
        ]);

        DB::transaction(function () use ($request, $address, $data) {
            $lockedAddress = StudentAddress::whereKey($address->id)->lockForUpdate()->firstOrFail();
            $this->authorizeOwner($request, $lockedAddress);

            if ($data['is_primary'] ?? false) {
                StudentAddress::where('user_id', $request->user()->id)
                    ->whereKeyNot($lockedAddress->id)
                    ->update(['is_primary' => false]);
            }

            $lockedAddress->update($data);
        });

        return response()->json([
            'data' => StudentAddress::findOrFail($address->id),
        ]);
    }

    public function destroy(Request $request, StudentAddress $address)
    {
        $this->authorizeOwner($request, $address);
        $address->delete();

        return response()->json(['message' => 'Alamat berhasil dihapus.']);
    }

    private function authorizeOwner(Request $request, StudentAddress $address): void
    {
        abort_unless($address->user_id === $request->user()->id, 404);
    }
}
