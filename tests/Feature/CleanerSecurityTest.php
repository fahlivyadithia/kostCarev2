<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CleanerSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_cleaner_cannot_access_other_cleaners_assignment(): void
    {
        $cleaner1 = User::factory()->create(['role' => 'cleaner']);
        $cleaner2 = User::factory()->create(['role' => 'cleaner']);
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $service = Service::create([
            'name' => 'Test Service',
            'description' => 'Test',
            'price' => 50000,
            'duration' => 60,
            'status' => true,
        ]);

        $order = Order::create([
            'user_id' => $student->id,
            'service_id' => $service->id,
            'order_date' => now()->addDay()->toDateString(),
            'order_time' => '10:00',
            'address' => 'Test Address',
            'status' => 'verified',
        ]);

        $assignment = Assignment::create([
            'order_id' => $order->id,
            'cleaner_id' => $cleaner1->id,
            'accepted_at' => now(),
            'status' => 'diterima',
        ]);

        // Cleaner 2 trying to access Cleaner 1's assignment should be forbidden
        $this->actingAs($cleaner2)
            ->get(route('cleaner.jobs.show', $assignment))
            ->assertForbidden();
    }

    public function test_cleaner_cannot_update_other_cleaners_assignment(): void
    {
        Storage::fake('public');
        
        $cleaner1 = User::factory()->create(['role' => 'cleaner']);
        $cleaner2 = User::factory()->create(['role' => 'cleaner']);
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $service = Service::create([
            'name' => 'Test Service',
            'description' => 'Test',
            'price' => 50000,
            'duration' => 60,
            'status' => true,
        ]);

        $order = Order::create([
            'user_id' => $student->id,
            'service_id' => $service->id,
            'order_date' => now()->addDay()->toDateString(),
            'order_time' => '10:00',
            'address' => 'Test Address',
            'status' => 'verified',
        ]);

        $assignment = Assignment::create([
            'order_id' => $order->id,
            'cleaner_id' => $cleaner1->id,
            'accepted_at' => now(),
            'status' => 'diterima',
        ]);

        // Cleaner 2 trying to update Cleaner 1's assignment should be forbidden
        $this->actingAs($cleaner2)
            ->patch(route('cleaner.jobs.update', $assignment), [
                'status' => 'sedang_dikerjakan',
                'photo_before' => UploadedFile::fake()->create('test.jpg', 100, 'image/jpeg'),
            ])
            ->assertForbidden();
    }

    public function test_file_upload_rejects_oversized_files(): void
    {
        Storage::fake('public');

        $cleaner = User::factory()->create(['role' => 'cleaner']);
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $service = Service::create([
            'name' => 'Test Service',
            'description' => 'Test',
            'price' => 50000,
            'duration' => 60,
            'status' => true,
        ]);

        $order = Order::create([
            'user_id' => $student->id,
            'service_id' => $service->id,
            'order_date' => now()->addDay()->toDateString(),
            'order_time' => '10:00',
            'address' => 'Test Address',
            'status' => 'verified',
        ]);

        $assignment = Assignment::create([
            'order_id' => $order->id,
            'cleaner_id' => $cleaner->id,
            'accepted_at' => now(),
            'status' => 'diterima',
        ]);

        // Try to upload file larger than 5MB (5120 KB)
        $response = $this->actingAs($cleaner)->patch(route('cleaner.jobs.update', $assignment), [
            'status' => 'sedang_dikerjakan',
            'photo_before' => UploadedFile::fake()->create('large.jpg', 6000, 'image/jpeg'), // 6MB
        ]);

        $response->assertSessionHasErrors('photo_before');
    }

    public function test_file_upload_rejects_non_image_files(): void
    {
        Storage::fake('public');

        $cleaner = User::factory()->create(['role' => 'cleaner']);
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $service = Service::create([
            'name' => 'Test Service',
            'description' => 'Test',
            'price' => 50000,
            'duration' => 60,
            'status' => true,
        ]);

        $order = Order::create([
            'user_id' => $student->id,
            'service_id' => $service->id,
            'order_date' => now()->addDay()->toDateString(),
            'order_time' => '10:00',
            'address' => 'Test Address',
            'status' => 'verified',
        ]);

        $assignment = Assignment::create([
            'order_id' => $order->id,
            'cleaner_id' => $cleaner->id,
            'accepted_at' => now(),
            'status' => 'diterima',
        ]);

        // Try to upload PDF file
        $response = $this->actingAs($cleaner)->patch(route('cleaner.jobs.update', $assignment), [
            'status' => 'sedang_dikerjakan',
            'photo_before' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
        ]);

        $response->assertSessionHasErrors('photo_before');
    }

    public function test_cleaner_cannot_skip_status_transition(): void
    {
        Storage::fake('public');

        $cleaner = User::factory()->create(['role' => 'cleaner']);
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $service = Service::create([
            'name' => 'Test Service',
            'description' => 'Test',
            'price' => 50000,
            'duration' => 60,
            'status' => true,
        ]);

        $order = Order::create([
            'user_id' => $student->id,
            'service_id' => $service->id,
            'order_date' => now()->addDay()->toDateString(),
            'order_time' => '10:00',
            'address' => 'Test Address',
            'status' => 'verified',
        ]);

        $assignment = Assignment::create([
            'order_id' => $order->id,
            'cleaner_id' => $cleaner->id,
            'accepted_at' => now(),
            'status' => 'diterima',
        ]);

        // Try to skip from 'diterima' directly to 'selesai'
        $response = $this->actingAs($cleaner)->patch(route('cleaner.jobs.update', $assignment), [
            'status' => 'selesai',
            'photo_after' => UploadedFile::fake()->create('after.jpg', 100, 'image/jpeg'),
        ]);

        $response->assertStatus(422); // Unprocessable Entity
    }

    public function test_mahasiswa_cannot_access_cleaner_routes(): void
    {
        $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($mahasiswa)
            ->get(route('cleaner.jobs.index'))
            ->assertForbidden();
    }

    public function test_admin_cannot_access_cleaner_routes(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('cleaner.jobs.index'))
            ->assertForbidden();
    }

    public function test_rate_limiting_on_accept_job(): void
    {
        $cleaner = User::factory()->create(['role' => 'cleaner']);
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $service = Service::create([
            'name' => 'Test Service',
            'description' => 'Test',
            'price' => 50000,
            'duration' => 60,
            'status' => true,
        ]);

        // Create multiple orders
        for ($i = 0; $i < 12; $i++) {
            $order = Order::create([
                'user_id' => $student->id,
                'service_id' => $service->id,
                'order_date' => now()->addDays($i)->toDateString(),
                'order_time' => '10:00',
                'address' => 'Test Address',
                'status' => 'verified',
            ]);

            // Try to accept job - should hit rate limit after 10 attempts
            $response = $this->actingAs($cleaner)
                ->post(route('cleaner.jobs.accept', $order));

            if ($i < 10) {
                $this->assertTrue(in_array($response->status(), [302, 409])); // Redirect or conflict
            } else {
                $response->assertStatus(429); // Too Many Requests
            }
        }
    }

    public function test_description_length_validation(): void
    {
        Storage::fake('public');

        $cleaner = User::factory()->create(['role' => 'cleaner']);
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $service = Service::create([
            'name' => 'Test Service',
            'description' => 'Test',
            'price' => 50000,
            'duration' => 60,
            'status' => true,
        ]);

        $order = Order::create([
            'user_id' => $student->id,
            'service_id' => $service->id,
            'order_date' => now()->addDay()->toDateString(),
            'order_time' => '10:00',
            'address' => 'Test Address',
            'status' => 'verified',
        ]);

        $assignment = Assignment::create([
            'order_id' => $order->id,
            'cleaner_id' => $cleaner->id,
            'accepted_at' => now(),
            'status' => 'diterima',
        ]);

        // Try to submit description longer than 2000 characters
        $longDescription = str_repeat('a', 2001);

        $response = $this->actingAs($cleaner)->patch(route('cleaner.jobs.update', $assignment), [
            'status' => 'sedang_dikerjakan',
            'photo_before' => UploadedFile::fake()->create('before.jpg', 100, 'image/jpeg'),
            'description' => $longDescription,
        ]);

        $response->assertSessionHasErrors('description');
    }
}
