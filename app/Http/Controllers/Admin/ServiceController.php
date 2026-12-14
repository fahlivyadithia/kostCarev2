<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::latest()->paginate(15);

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        $categories = array_keys(Service::CATEGORIES);

        return view('admin.services.create', compact('categories'));
    }

    public function store(Request $request)
    {
        Service::create($this->validated($request));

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

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['nullable', 'string', Rule::in(array_keys(Service::CATEGORIES))],
            'description' => ['required', 'string', 'max:2000'],
            'includes_text' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'duration' => ['required', 'integer', 'min:1', 'max:1440'],
            'image' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['0', '1', 0, 1])],
        ]);

        $data['category'] = $data['category'] ?? 'Cleaning Kamar';
        if (array_key_exists('includes_text', $data)) {
            $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $data['includes_text']))));
            $data['includes'] = $lines !== [] ? $lines : null;
            unset($data['includes_text']);
        }

        return $data;
    }
}
