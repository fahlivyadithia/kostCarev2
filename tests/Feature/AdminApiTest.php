<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_api_requires_authentication_and_admin_role(): void
    {
        $this->getJson('/api/admin/services')->assertUnauthorized();

        $student = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($student, 'sanctum')
            ->getJson('/api/admin/services')
            ->assertForbidden();
    }

    public function test_admin_can_login_and_revoke_an_api_token(): void
    {
        User::factory()->create([
            'email' => 'api-admin@example.test',
            'password' => 'test-password',
            'role' => 'admin',
        ]);

        $login = $this->postJson('/api/admin/login', [
            'email' => 'api-admin@example.test',
            'password' => 'test-password',
        ])->assertOk()
            ->assertJsonPath('token_type', 'Bearer');

        $token = $login->json('token');

        $this->withToken($token)
            ->getJson('/api/admin/services')
            ->assertOk();

        $this->withToken($token)
            ->postJson('/api/admin/logout')
            ->assertOk();

        $this->app['auth']->forgetGuards();

        $this->withToken($token)
            ->getJson('/api/admin/services')
            ->assertUnauthorized();
    }

    public function test_admin_can_manage_services_and_invalid_data_returns_bad_request(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin, 'sanctum');

        $this->postJson('/api/admin/services', [])
            ->assertStatus(400)
            ->assertJsonValidationErrors(['name', 'description', 'price', 'duration', 'status']);

        $service = $this->postJson('/api/admin/services', [
            'name' => 'API Cleaning',
            'category' => 'Cleaning Kamar',
            'description' => 'Layanan dari API',
            'includes' => ['Sapu dan pel'],
            'price' => 50000,
            'duration' => 60,
            'status' => true,
        ])->assertCreated()
            ->assertJsonPath('data.name', 'API Cleaning')
            ->json('data');

        $this->getJson('/api/admin/services/'.$service['id'])
            ->assertOk()
            ->assertJsonPath('data.name', 'API Cleaning');

        $this->getJson('/api/admin/services/999999')
            ->assertNotFound();

        $this->patchJson('/api/admin/services/'.$service['id'], [
            'name' => 'API Cleaning Updated',
        ])->assertOk()
            ->assertJsonPath('data.name', 'API Cleaning Updated');

        $this->deleteJson('/api/admin/services/'.$service['id'])
            ->assertOk();
    }

    public function test_admin_can_manage_cleaners(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin, 'sanctum');

        $cleaner = $this->postJson('/api/admin/cleaners', [
            'name' => 'Cleaner API',
            'email' => 'cleaner-api@example.test',
            'phone' => '08123456789',
            'password' => 'cleaner-password',
        ])->assertCreated()
            ->assertJsonMissingPath('data.password')
            ->json('data');

        $this->getJson('/api/admin/cleaners/'.$cleaner['id'])
            ->assertOk()
            ->assertJsonPath('data.role', 'cleaner');

        $this->patchJson('/api/admin/cleaners/'.$cleaner['id'], [
            'name' => 'Cleaner API Updated',
        ])->assertOk()
            ->assertJsonPath('data.name', 'Cleaner API Updated');

        $this->deleteJson('/api/admin/cleaners/'.$cleaner['id'])
            ->assertOk();
    }

    public function test_admin_can_create_update_and_release_assignments(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $cleaner = User::factory()->create(['role' => 'cleaner']);
        $replacementCleaner = User::factory()->create(['role' => 'cleaner']);
        $service = Service::create([
            'name' => 'Assignment API Service',
            'description' => 'Layanan untuk tes API',
            'price' => 50000,
            'duration' => 60,
            'status' => true,
        ]);
        $order = Order::create([
            'user_id' => $student->id,
            'service_id' => $service->id,
            'order_date' => now()->addDay()->toDateString(),
            'order_time' => '10:00',
            'address' => 'Alamat tes',
            'status' => 'verified',
        ]);

        $this->actingAs($admin, 'sanctum');

        $assignment = $this->postJson('/api/admin/assignments', [
            'order_id' => $order->id,
            'cleaner_id' => $cleaner->id,
        ])->assertCreated()
            ->assertJsonPath('data.cleaner_id', $cleaner->id)
            ->json('data');

        $this->getJson('/api/admin/assignments/'.$assignment['id'])
            ->assertOk();

        $this->putJson('/api/admin/assignments/'.$assignment['id'], [
            'cleaner_id' => $replacementCleaner->id,
        ])->assertOk()
            ->assertJsonPath('data.cleaner_id', $replacementCleaner->id);

        $this->deleteJson('/api/admin/assignments/'.$assignment['id'])
            ->assertOk();

        $this->assertDatabaseMissing('assignments', ['id' => $assignment['id']]);
        $this->assertSame('verified', $order->fresh()->status);
    }
}
