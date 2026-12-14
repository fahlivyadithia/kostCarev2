<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $dailyOrders = Order::query()
                ->selectRaw('DATE(order_date) as date, COUNT(*) as total')
                ->where('order_date', '>=', now()->subDays(30)->toDateString())
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            $revenueMonthExpression = match (Order::resolveConnection()->getDriverName()) {
                'sqlite' => "strftime('%Y-%m', order_date)",
                'mysql' => "DATE_FORMAT(order_date, '%Y-%m')",
                default => throw new \RuntimeException('Unsupported database driver for dashboard revenue chart.'),
            };

            $monthlyRevenue = Order::query()
                ->whereIn('status', ['completed', 'in_progress'])
                ->selectRaw("$revenueMonthExpression as month, SUM(COALESCE(total_price, 0)) as total")
                ->groupBy('month')
                ->orderBy('month')
                ->limit(12)
                ->get();

            $statusDistribution = Order::query()
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');

            $activities = collect();
            foreach (Order::with(['user', 'service'])->latest()->take(8)->get() as $order) {
                $activities->push([
                    'icon' => 'bi-bag-check',
                    'color' => 'success',
                    'title' => $order->user?->name.' membuat pesanan',
                    'detail' => $order->service?->name,
                    'time' => $order->created_at,
                ]);
            }
            foreach (Assignment::with(['cleaner', 'order.service'])->latest()->take(8)->get() as $assignment) {
                $title = match ($assignment->status) {
                    'selesai' => ($assignment->cleaner?->name ?? 'Cleaner').' menyelesaikan pekerjaan',
                    'sedang_dikerjakan' => ($assignment->cleaner?->name ?? 'Cleaner').' mulai mengerjakan',
                    'diterima' => ($assignment->cleaner?->name ?? 'Cleaner').' menerima penugasan',
                    default => 'Penugasan dibuat untuk '.($assignment->cleaner?->name ?? 'petugas'),
                };
                $activities->push([
                    'icon' => 'bi-person-check',
                    'color' => 'primary',
                    'title' => $title,
                    'detail' => $assignment->order?->service?->name,
                    'time' => $assignment->updated_at,
                ]);
            }
            $activities = $activities->sortByDesc('time')->take(6);

            return view('dashboard.admin', [
                'orders' => Order::count(),
                'pending' => Order::where('status', 'pending')->count(),
                'running' => Order::where('status', 'in_progress')->count(),
                'completed' => Order::where('status', 'completed')->count(),
                'assignments' => Assignment::count(),
                'cleaners' => User::where('role', 'cleaner')->count(),
                'activeServices' => Service::where('status', true)->count(),
                'recentOrders' => Order::with(['user', 'service'])->latest()->take(5)->get(),
                'dailyOrders' => $dailyOrders,
                'monthlyRevenue' => $monthlyRevenue,
                'statusDistribution' => $statusDistribution,
                'activities' => $activities,
                'today' => Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY'),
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
