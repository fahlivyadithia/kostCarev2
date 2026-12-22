<?php

namespace App\Http\Controllers\Api\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Service;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $favorites = Favorite::with('service:id,name,slug,category,price')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json(['data' => $favorites]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'service_id' => ['required', 'integer', 'exists:services,id'],
        ]);
        $service = Service::where('status', true)->findOrFail($data['service_id']);
        $favorite = Favorite::firstOrCreate([
            'user_id' => $request->user()->id,
            'service_id' => $service->id,
        ]);

        return response()->json(
            ['data' => $favorite->load('service:id,name,slug,category,price')],
            $favorite->wasRecentlyCreated ? 201 : 200
        );
    }

    public function destroy(Request $request, Service $service)
    {
        $favorite = Favorite::where('user_id', $request->user()->id)
            ->where('service_id', $service->id)
            ->firstOrFail();
        $favorite->delete();

        return response()->json(['message' => 'Layanan dihapus dari favorit.']);
    }
}
