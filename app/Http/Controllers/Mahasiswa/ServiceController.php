<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $category = (string) $request->query('category', '');
        $priceRange = (string) $request->query('price_range', '');
        $sort = (string) $request->query('sort', 'latest');

        $query = Service::query()->where('status', true);

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($category !== '' && array_key_exists($category, Service::CATEGORIES)) {
            $query->where('category', $category);
        }

        match ($priceRange) {
            'under_30' => $query->where('price', '<=', 30000),
            '30_60' => $query->whereBetween('price', [30000, 60000]),
            '60_100' => $query->whereBetween('price', [60000, 100000]),
            'over_100' => $query->where('price', '>', 100000),
            default => null,
        };

        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc')->orderBy('name'),
            'price_desc' => $query->orderBy('price', 'desc')->orderBy('name'),
            'popular' => $query->withCount('orders')->orderByDesc('orders_count')->orderBy('price'),
            default => $query->latest('created_at')->latest('id'),
        };

        $services = $query->paginate(12)->withQueryString();

        $categoryCounts = Service::where('status', true)
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $totalActiveServices = Service::where('status', true)->count();

        $hasActiveFilter = $search !== ''
            || $category !== ''
            || $priceRange !== ''
            || ($sort !== '' && $sort !== 'latest')
            || $services->currentPage() > 1;

        // Curated marketplace discovery sections (always powered by database)
        $popularServices = Service::where('status', true)
            ->withCount('orders')
            ->orderByDesc('orders_count')
            ->orderBy('price')
            ->take(4)
            ->get();

        $recommendedForKos = Service::where('status', true)
            ->where(function ($q) {
                $q->whereIn('slug', [
                    'cleaning-kamar-standar',
                    'paket-cleaning-kos-lengkap',
                    'cuci-dan-lipat-pakaian',
                    'ganti-sprei-dan-merapikan-kasur',
                ])->orWhereIn('category', ['Cleaning Kamar', 'Laundry']);
            })
            ->withCount('orders')
            ->orderByRaw("CASE WHEN slug IN ('cleaning-kamar-standar','paket-cleaning-kos-lengkap','cuci-dan-lipat-pakaian','ganti-sprei-dan-merapikan-kasur') THEN 0 ELSE 1 END")
            ->orderByDesc('orders_count')
            ->orderBy('price')
            ->take(4)
            ->get();

        $budgetServices = Service::where('status', true)
            ->where('price', '<=', 35000)
            ->orderBy('price', 'asc')
            ->orderBy('name')
            ->take(4)
            ->get();

        $deepCleaningServices = Service::where('status', true)
            ->where('category', 'Deep Cleaning')
            ->orderBy('price', 'asc')
            ->take(4)
            ->get();

        return view('mahasiswa.services.index', [
            'services' => $services,
            'categories' => Service::CATEGORIES,
            'categoryCounts' => $categoryCounts,
            'totalActiveServices' => $totalActiveServices,
            'hasActiveFilter' => $hasActiveFilter,
            'popularServices' => $popularServices,
            'recommendedForKos' => $recommendedForKos,
            'budgetServices' => $budgetServices,
            'deepCleaningServices' => $deepCleaningServices,
            'filters' => [
                'search' => $search,
                'category' => $category,
                'price_range' => $priceRange,
                'sort' => $sort,
            ],
        ]);
    }

    public function show(Service $service)
    {
        abort_unless($service->status, 404);

        $relatedServices = Service::where('status', true)
            ->where('id', '!=', $service->id)
            ->where('category', $service->category)
            ->orderBy('price')
            ->take(3)
            ->get();

        if ($relatedServices->isEmpty()) {
            $relatedServices = Service::where('status', true)
                ->where('id', '!=', $service->id)
                ->orderBy('price')
                ->take(3)
                ->get();
        }

        $isFavorite = Favorite::where('user_id', auth()->id())
            ->where('service_id', $service->id)
            ->exists();

        return view('mahasiswa.services.show', compact('service', 'relatedServices', 'isFavorite'));
    }
}
