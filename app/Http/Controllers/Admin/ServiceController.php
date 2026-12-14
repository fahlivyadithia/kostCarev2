<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $services = Service::query()
            ->when($request->filled('search'), fn ($query) => $query->where('name', 'like', '%'.$request->search.'%'))
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->category))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status === 'active'))
            ->when($request->filled('sort'), fn ($query) => $request->sort === 'price_desc'
                ? $query->orderByDesc('price')
                : $query->orderBy('price'))
            ->when(! $request->filled('sort'), fn ($query) => $query->latest())
            ->paginate(12)
            ->withQueryString();

        $categories = array_keys(Service::CATEGORIES);
        return view('admin.services.index', compact('services', 'categories'));
    }

    public function create()
    {
        $categories = array_keys(Service::CATEGORIES);

        return view('admin.services.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data = $this->storeImage($request, $data);
        Service::create($data);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        $categories = array_keys(Service::CATEGORIES);

        return view('admin.services.edit', compact('service', 'categories'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $this->validated($request);
        $data = $this->storeImage($request, $data, $service);
        if ($service->name !== $data['name']) {
            $data['slug'] = Service::generateUniqueSlug($data['name'], $service->id);
        }
        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        if ($service->orders()->exists()) {
            return back()->with('error', 'Layanan sudah digunakan oleh pesanan. Nonaktifkan layanan sebagai gantinya.');
        }

        $service->delete();

        return back()->with('success', 'Layanan berhasil dihapus.');
    }

    public function show(Service $service)
    {
        $service->loadCount('orders');
        return view('admin.services.show', compact('service'));
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['nullable', 'string', Rule::in(array_keys(Service::CATEGORIES))],
            'description' => ['required', 'string', 'max:2000'],
            'includes_text' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'duration' => ['required', 'integer', 'min:1', 'max:1440'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['0', '1', 0, 1])],
        ]);

        $data['category'] = $data['category'] ?? 'Cleaning Kamar';
        if (array_key_exists('includes_text', $data)) {
            $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $data['includes_text']))));
            $data['includes'] = $lines !== [] ? $lines : null;
            unset($data['includes_text']);
        }
        if (! array_key_exists('image', $data) && $request->filled('image_path')) {
            $data['image'] = $request->input('image_path');
        }
        unset($data['image_path']);

        return $data;
    }

    private function storeImage(Request $request, array $data, ?Service $service = null): array
    {
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('services', 'public');
            $data['image'] = 'storage/'.$path;
            if ($service && $service->image && str_starts_with($service->image, 'storage/services/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $service->image));
            }
        } else {
            unset($data['image']);
        }
        return $data;
    }
}
