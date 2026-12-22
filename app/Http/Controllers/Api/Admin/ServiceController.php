<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['sometimes', 'string', 'max:120'],
            'category' => ['sometimes', 'nullable', Rule::in(array_keys(Service::CATEGORIES))],
            'status' => ['sometimes', 'boolean'],
            'sort' => ['sometimes', Rule::in(['price_asc', 'price_desc'])],
        ]);

        $services = Service::query()
            ->when($request->filled('search'), fn ($query) => $query->where('name', 'like', '%'.$request->input('search').'%'))
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->input('category')))
            ->when($request->has('status'), fn ($query) => $query->where('status', $request->boolean('status')))
            ->when($request->input('sort') === 'price_desc', fn ($query) => $query->orderByDesc('price'))
            ->when($request->input('sort') === 'price_asc', fn ($query) => $query->orderBy('price'))
            ->when(! $request->filled('sort'), fn ($query) => $query->latest())
            ->paginate(12)
            ->withQueryString();

        return response()->json($services);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validated($request);
        $this->storeImage($request, $data);
        $service = Service::create($data);

        return response()->json(['data' => $service], 201);
    }

    public function show(Service $service): JsonResponse
    {
        $service->loadCount('orders');

        return response()->json(['data' => $service]);
    }

    public function update(Request $request, Service $service): JsonResponse
    {
        $data = $this->validated($request, partial: true);

        if (array_key_exists('name', $data) && $service->name !== $data['name']) {
            $data['slug'] = Service::generateUniqueSlug($data['name'], $service->id);
        }

        $this->storeImage($request, $data, $service);
        $service->update($data);

        return response()->json(['data' => $service->fresh()]);
    }

    public function destroy(Service $service): JsonResponse
    {
        if ($service->orders()->exists()) {
            return response()->json([
                'message' => 'Layanan sudah digunakan oleh pesanan. Nonaktifkan layanan sebagai gantinya.',
            ], 409);
        }

        $this->deleteStoredImage($service->image);
        $service->delete();

        return response()->json(['message' => 'Layanan berhasil dihapus.']);
    }

    private function validated(Request $request, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'name' => [$required, 'string', 'max:120'],
            'category' => ['nullable', 'string', Rule::in(array_keys(Service::CATEGORIES))],
            'description' => [$required, 'string', 'max:2000'],
            'includes' => ['sometimes', 'nullable', 'array'],
            'includes.*' => ['string', 'max:255'],
            'price' => [$required, 'numeric', 'min:0', 'max:9999999999'],
            'duration' => [$required, 'integer', 'min:1', 'max:1440'],
            'image' => ['sometimes', 'nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'status' => [$required, 'boolean'],
        ]);
    }

    private function storeImage(Request $request, array &$data, ?Service $service = null): void
    {
        if ($request->hasFile('image')) {
            $this->deleteStoredImage($service?->image);
            $data['image'] = 'storage/'.$request->file('image')->store('services', 'public');
        } elseif (array_key_exists('image', $data) && $data['image'] === null && $service) {
            $this->deleteStoredImage($service->image);
        } else {
            unset($data['image']);
        }
    }

    private function deleteStoredImage(?string $image): void
    {
        if ($image && str_starts_with($image, 'storage/services/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $image));
        }
    }
}
