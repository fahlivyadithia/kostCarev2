<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaMarketplaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_seeder_populates_all_15_required_services(): void
    {
        $this->seed(ServiceSeeder::class);

        $this->assertGreaterThanOrEqual(15, Service::count());
        $this->assertDatabaseHas('services', ['name' => 'Cleaning Kamar Standar', 'price' => 35000, 'status' => true]);
        $this->assertDatabaseHas('services', ['name' => 'Premium Deep Cleaning', 'price' => 150000, 'status' => true]);
        $this->assertDatabaseHas('services', ['name' => 'Cuci dan Lipat Pakaian', 'category' => 'Laundry', 'price' => 20000]);
    }

    public function test_student_dashboard_displays_database_statistics_categories_and_recent_orders(): void
    {
        $this->seed(ServiceSeeder::class);
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $service = Service::where('name', 'Cleaning Kamar Standar')->firstOrFail();

        Order::create([
            'user_id' => $student->id,
            'service_id' => $service->id,
            'order_date' => now()->addDay()->toDateString(),
            'order_time' => '10:00',
            'address' => 'Asrama Telkom Gedung 2',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($student)->get(route('dashboard'));
        $response->assertOk();
        $response->assertSee('Ruangan Bersih, Pikiran Lebih Tenang');
        $response->assertSee('Cleaning Kamar Standar');
        $response->assertSee('Cleaning Kamar Mandi');
    }

    public function test_catalog_search_category_price_filter_sorting_and_pagination_work(): void
    {
        $this->seed(ServiceSeeder::class);
        $student = User::factory()->create(['role' => 'mahasiswa']);

        // Default catalog page 1 (12 items out of 15) + curated sections and page 2 (3 items)
        $this->actingAs($student)->get(route('mahasiswa.services.index'))
            ->assertOk()
            ->assertSee('Katalog Layanan KostCare')
            ->assertSee('Layanan Paling Populer')
            ->assertSee('Rekomendasi Untuk Anak Kos')
            ->assertSee('Paket Hemat')
            ->assertSee('Layanan Deep Cleaning')
            ->assertSee('Semua Layanan KostCare');

        $this->actingAs($student)->get(route('mahasiswa.services.index', ['page' => 2]))
            ->assertOk();

        // Search by name
        $searchResponse = $this->actingAs($student)->get(route('mahasiswa.services.index', ['search' => 'Sofa']));
        $searchResponse->assertOk()->assertSee('Cleaning Sofa');
        $this->assertFalse($searchResponse->viewData('services')->pluck('name')->contains('Cleaning Dapur'));

        // Filter by category
        $catResponse = $this->actingAs($student)->get(route('mahasiswa.services.index', ['category' => 'Laundry']));
        $catResponse->assertOk()->assertSee('Cuci dan Lipat Pakaian');
        $this->assertFalse($catResponse->viewData('services')->pluck('name')->contains('Cleaning Kamar Mandi'));

        // Filter by price range
        $priceResponse = $this->actingAs($student)->get(route('mahasiswa.services.index', ['price_range' => 'over_100']));
        $priceResponse->assertOk()->assertSee('Premium Deep Cleaning');
        $this->assertFalse($priceResponse->viewData('services')->pluck('name')->contains('Cuci dan Lipat Pakaian'));

        // Sorting cheapest first
        $response = $this->actingAs($student)->get(route('mahasiswa.services.index', ['sort' => 'price_asc']));
        $response->assertOk();
        $services = $response->viewData('services');
        $this->assertEquals(20000, (float) $services->first()->price);
        // Service detail & booking pre-selection
        $sofa = Service::where('name', 'Cleaning Sofa')->firstOrFail();
        $this->actingAs($student)->get(route('mahasiswa.services.show', $sofa))
            ->assertOk()
            ->assertSee('Cleaning Sofa')
            ->assertSee('Pekerjaan yang Termasuk dalam Layanan');

        $this->actingAs($student)->get(route('mahasiswa.orders.create', ['service_id' => $sofa->id]))
            ->assertOk()
            ->assertSee('Ringkasan Harga')
            ->assertSee('Rp45.000');
    }

    public function test_student_cannot_view_or_order_inactive_service_and_cannot_tamper_price(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $inactive = Service::create([
            'name' => 'Layanan Nonaktif',
            'category' => 'Cleaning Kamar',
            'description' => 'Tidak aktif.',
            'price' => 45000,
            'duration' => 60,
            'status' => false,
        ]);
        $active = Service::create([
            'name' => 'Layanan Aktif',
            'category' => 'Cleaning Kamar',
            'description' => 'Aktif.',
            'price' => 35000,
            'duration' => 60,
            'status' => true,
        ]);

        // Inactive service detail returns 404
        $this->actingAs($student)->get(route('mahasiswa.services.show', $inactive))->assertNotFound();

        // Booking page with inactive service redirects back to catalog
        $this->actingAs($student)->get(route('mahasiswa.orders.create', ['service_id' => $inactive->id]))
            ->assertRedirect(route('mahasiswa.services.index'));

        // Cannot submit order for inactive service
        $this->actingAs($student)->post(route('mahasiswa.orders.store'), [
            'service_id' => $inactive->id,
            'order_date' => now()->addDay()->toDateString(),
            'order_time' => '09:00',
            'address' => 'Sukabirus',
        ])->assertSessionHasErrors('service_id');

        // Tampered total_price / price in POST request is ignored; DB price is used
        $this->actingAs($student)->post(route('mahasiswa.orders.store'), [
            'service_id' => $active->id,
            'total_price' => 1,
            'price' => 1,
            'order_date' => now()->addDay()->toDateString(),
            'order_time' => '09:00',
            'address' => 'Sukabirus No 10',
        ])->assertRedirect(route('mahasiswa.orders.index'));

        $order = Order::firstOrFail();
        $this->assertEquals(35000.00, (float) $order->total_price);
    }

    public function test_student_orders_page_filters_by_status(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $service = Service::create([
            'name' => 'Cleaning Kamar Standar',
            'category' => 'Cleaning Kamar',
            'description' => 'Pembersihan kamar.',
            'price' => 35000,
            'duration' => 60,
            'status' => true,
        ]);

        Order::create([
            'user_id' => $student->id,
            'service_id' => $service->id,
            'order_date' => now()->addDay()->toDateString(),
            'order_time' => '09:00',
            'address' => 'Alamat Menunggu',
            'status' => 'pending',
        ]);
        Order::create([
            'user_id' => $student->id,
            'service_id' => $service->id,
            'order_date' => now()->addDays(2)->toDateString(),
            'order_time' => '10:00',
            'address' => 'Alamat Selesai',
            'status' => 'completed',
        ]);

        $this->actingAs($student)->get(route('mahasiswa.orders.index', ['status' => 'pending']))
            ->assertOk()
            ->assertSee('Alamat Menunggu')
            ->assertDontSee('Alamat Selesai');

        $this->actingAs($student)->get(route('mahasiswa.orders.index', ['status' => 'completed']))
            ->assertOk()
            ->assertSee('Alamat Selesai')
            ->assertDontSee('Alamat Menunggu');
    }
}
