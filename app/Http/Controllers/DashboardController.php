<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return view('dashboard.admin', [
                'orders' => Order::count(),
                'pending' => Order::where('status', 'pending')->count(),
                'assignments' => Assignment::count(),
                'cleaners' => User::where('role', 'cleaner')->count(),
                'recentOrders' => Order::with(['user', 'service'])->latest()->take(5)->get(),
            ]);
        }

        if ($user->role === 'cleaner') {
            return view('dashboard.cleaner', [
                'available' => Order::where('status', 'verified')->whereDoesntHave('assignment')->count(),
                'myAssignments' => Assignment::with('order.service')
                    ->where('cleaner_id', $user->id)->latest()->take(5)->get(),
            ]);
        }

        $categoryCounts = Service::where('status', true)
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $popularServices = Service::where('status', true)
            ->withCount('orders')
            ->orderByDesc('orders_count')
            ->orderBy('price')
            ->take(4)
            ->get();

        return view('dashboard.mahasiswa', [
            'orders' => $user->orders()->count(),
            'activeOrders' => $user->orders()->whereNotIn('status', ['completed', 'cancelled'])->count(),
            'services' => Service::where('status', true)->count(),
            'recentOrders' => $user->orders()->with(['service', 'assignment.cleaner'])->latest()->take(5)->get(),
            'categories' => Service::CATEGORIES,
            'categoryCounts' => $categoryCounts,
            'popularServices' => $popularServices,
        ]);
    }
}
