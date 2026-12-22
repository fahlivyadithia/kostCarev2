<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Service;
use App\Models\StudentAddress;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_order_api_supports_json_crud_and_preserves_order_rules(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $service = $this->createService();

        $this->actingAs($student)->getJson('/api/mahasiswa/orders')->assertOk();

        $created = $this->actingAs($student)->postJson('/api/mahasiswa/orders', [
            'service_id' => $service->id,
            'order_date' => now()->addDay()->toDateString(),
            'order_time' => '10:00',
            'address' => 'Asrama Telkom Gedung 2',
        ])->assertCreated()->assertJsonPath('data.status', 'pending');

        $orderId = $created->json('data.id');
        $order = Order::findOrFail($orderId);
        $this->assertSame($student->id, $order->user_id);
        $this->assertSame((float) $service->price, (float) $order->total_price);

        $this->actingAs($student)->getJson("/api/mahasiswa/orders/{$orderId}")->assertOk();
        $this->actingAs($student)->patchJson("/api/mahasiswa/orders/{$orderId}", [
            'address' => 'Sukabirus No. 10',
        ])->assertOk()->assertJsonPath('data.address', 'Sukabirus No. 10');

        $this->actingAs($student)->deleteJson("/api/mahasiswa/orders/{$orderId}")
            ->assertOk()
            ->assertJsonPath('message', 'Pesanan berhasil dibatalkan.');
        $this->assertDatabaseHas('orders', ['id' => $orderId, 'status' => 'cancelled']);
    }

    public function test_student_favorites_api_can_list_add_and_remove_only_own_favorites(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $service = $this->createService();

        $this->actingAs($student)->getJson('/api/mahasiswa/favorites')->assertOk();
        $this->actingAs($student)->postJson('/api/mahasiswa/favorites', [
            'service_id' => $service->id,
        ])->assertCreated()->assertJsonPath('data.service.id', $service->id);

        $this->actingAs($student)->postJson('/api/mahasiswa/favorites', [
            'service_id' => $service->id,
        ])->assertOk();
        $this->assertDatabaseCount('student_favorites', 1);

        $this->actingAs($student)->deleteJson("/api/mahasiswa/favorites/{$service->id}")
            ->assertOk();
        $this->assertDatabaseCount('student_favorites', 0);
    }

    public function test_student_addresses_api_supports_crud_and_keeps_primary_address_unique_per_student(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $this->actingAs($student)->getJson('/api/mahasiswa/addresses')->assertOk();

        $first = $this->actingAs($student)->postJson('/api/mahasiswa/addresses', [
            'label' => 'Kos',
            'address' => 'Jl. Sukabirus No. 10',
            'is_primary' => true,
        ])->assertCreated();
        $firstId = $first->json('data.id');

        $second = $this->actingAs($student)->postJson('/api/mahasiswa/addresses', [
            'label' => 'Asrama',
            'address' => 'Gedung 2',
            'is_primary' => true,
        ])->assertCreated();
        $secondId = $second->json('data.id');

        $this->assertDatabaseHas('student_addresses', ['id' => $firstId, 'is_primary' => false]);
        $this->assertDatabaseHas('student_addresses', ['id' => $secondId, 'is_primary' => true]);
        $this->actingAs($student)->getJson("/api/mahasiswa/addresses/{$secondId}")->assertOk();
        $this->actingAs($student)->putJson("/api/mahasiswa/addresses/{$secondId}", [
            'label' => 'Asrama Baru',
            'address' => 'Gedung 3',
        ])->assertOk()->assertJsonPath('data.address', 'Gedung 3');
        $this->actingAs($student)->deleteJson("/api/mahasiswa/addresses/{$secondId}")->assertOk();
        $this->assertDatabaseMissing('student_addresses', ['id' => $secondId]);
    }

    public function test_student_api_rejects_other_students_data_and_other_roles(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $otherStudent = User::factory()->create(['role' => 'mahasiswa']);
        $cleaner = User::factory()->create(['role' => 'cleaner']);
        $service = $this->createService();
        $order = Order::create([
            'user_id' => $owner->id,
            'service_id' => $service->id,
            'order_date' => now()->addDay()->toDateString(),
            'order_time' => '10:00',
            'address' => 'Alamat pemilik',
            'status' => 'pending',
        ]);
        $address = StudentAddress::create([
            'user_id' => $owner->id,
            'label' => 'Kos',
            'address' => 'Alamat pemilik',
        ]);

        $this->actingAs($otherStudent)->getJson("/api/mahasiswa/orders/{$order->id}")->assertNotFound();
        $this->actingAs($otherStudent)->getJson("/api/mahasiswa/addresses/{$address->id}")->assertNotFound();
        $this->actingAs($cleaner)->getJson('/api/mahasiswa/orders')->assertForbidden();
    }

    private function createService(): Service
    {
        return Service::create([
            'name' => 'Cleaning Kamar',
            'description' => 'Layanan kebersihan kamar.',
            'price' => 50000,
            'duration' => 60,
            'status' => true,
        ]);
    }
}
