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

class KostCareWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_create_an_order_and_cannot_access_another_students_order(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $otherStudent = User::factory()->create(['role' => 'mahasiswa']);
        $service = Service::create([
            'name' => 'Kamar Standar',
            'description' => 'Pembersihan kamar.',
            'price' => 50000,
            'duration' => 60,
            'status' => true,
        ]);

        $this->actingAs($student)->post(route('mahasiswa.orders.store'), [
            'service_id' => $service->id,
            'order_date' => now()->addDay()->toDateString(),
            'order_time' => '10:00',
            'address' => 'Asrama Telkom University',
            'notes' => 'Hubungi saat tiba.',
        ])->assertRedirect(route('mahasiswa.orders.index'));

        $order = Order::firstOrFail();
        $this->assertSame($student->id, $order->user_id);
        $this->actingAs($otherStudent)->get(route('mahasiswa.orders.show', $order))->assertNotFound();
    }

    public function test_roles_cannot_access_other_role_modules(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $cleaner = User::factory()->create(['role' => 'cleaner']);

        $this->actingAs($student)->get(route('admin.orders.index'))->assertForbidden();
        $this->actingAs($cleaner)->get(route('mahasiswa.orders.index'))->assertForbidden();
    }

    public function test_only_one_cleaner_can_claim_a_verified_job(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $cleaner = User::factory()->create(['role' => 'cleaner']);
        $otherCleaner = User::factory()->create(['role' => 'cleaner']);
        $service = Service::create([
            'name' => 'Kamar Standar',
            'description' => 'Pembersihan kamar.',
            'price' => 50000,
            'duration' => 60,
            'status' => true,
        ]);
        $order = Order::create([
            'user_id' => $student->id,
            'service_id' => $service->id,
            'order_date' => now()->addDay()->toDateString(),
            'order_time' => '10:00',
            'address' => 'Asrama Telkom University',
            'status' => 'verified',
        ]);

        $this->actingAs($cleaner)->post(route('cleaner.jobs.accept', $order))->assertRedirect(route('cleaner.jobs.index'));
        $this->actingAs($otherCleaner)->post(route('cleaner.jobs.accept', $order))->assertStatus(409);

        $this->assertSame(1, Assignment::where('order_id', $order->id)->count());
        $this->assertSame($cleaner->id, Assignment::firstOrFail()->cleaner_id);
    }

    public function test_login_redirects_to_dashboard_and_logout_uses_post(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa', 'password' => 'secret-password']);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'secret-password',
        ])->assertRedirect(route('dashboard'));

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_role_dashboards_and_module_pages_render(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $cleaner = User::factory()->create(['role' => 'cleaner']);
        $admin = User::factory()->create(['role' => 'admin']);
        $service = Service::create([
            'name' => 'Kamar Standar',
            'description' => 'Pembersihan kamar.',
            'price' => 50000,
            'duration' => 60,
            'status' => true,
        ]);
        $order = Order::create([
            'user_id' => $student->id,
            'service_id' => $service->id,
            'order_date' => now()->addDay()->toDateString(),
            'order_time' => '10:00',
            'address' => 'Asrama Telkom University',
            'status' => 'verified',
        ]);
        $assignment = Assignment::create([
            'order_id' => $order->id,
            'cleaner_id' => $cleaner->id,
            'accepted_at' => now(),
            'status' => 'diterima',
        ]);

        $this->actingAs($student)->get(route('dashboard'))->assertOk();
        $this->get(route('mahasiswa.orders.index'))->assertOk();
        $this->get(route('mahasiswa.orders.create'))->assertOk();
        $this->get(route('mahasiswa.orders.show', $order))->assertOk();
        $this->get(route('mahasiswa.orders.edit', $order))->assertForbidden();

        $this->actingAs($cleaner)->get(route('dashboard'))->assertOk();
        $this->get(route('cleaner.jobs.index'))->assertOk();
        $this->get(route('cleaner.jobs.show', $assignment))->assertOk();

        $this->actingAs($admin)->get(route('dashboard'))->assertOk();
        $this->get(route('admin.orders.index'))->assertOk();
        $this->get(route('admin.orders.show', $order))->assertOk();
        $this->get(route('admin.services.index'))->assertOk();
        $this->get(route('admin.services.create'))->assertOk();
        $this->get(route('admin.services.edit', $service))->assertOk();
        $this->get(route('admin.assignments.index'))->assertOk();
        $this->get(route('admin.cleaners.index'))->assertOk();
    }

    public function test_cleaner_must_upload_before_and_after_photos_to_complete_a_job(): void
    {
        Storage::fake('public');
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $cleaner = User::factory()->create(['role' => 'cleaner']);
        $service = Service::create([
            'name' => 'Kamar Standar',
            'description' => 'Pembersihan kamar.',
            'price' => 50000,
            'duration' => 60,
            'status' => true,
        ]);
        $order = Order::create([
            'user_id' => $student->id,
            'service_id' => $service->id,
            'order_date' => now()->addDay()->toDateString(),
            'order_time' => '10:00',
            'address' => 'Asrama Telkom University',
            'status' => 'verified',
        ]);
        $assignment = Assignment::create([
            'order_id' => $order->id,
            'cleaner_id' => $cleaner->id,
            'accepted_at' => now(),
            'status' => 'diterima',
        ]);

        $this->actingAs($cleaner)->patch(route('cleaner.jobs.update', $assignment), [
            'status' => 'sedang_dikerjakan',
            'photo_before' => UploadedFile::fake()->create('before.jpg', 10, 'image/jpeg'),
        ])->assertRedirect(route('cleaner.jobs.show', $assignment));
        $this->assertSame('in_progress', $order->fresh()->status);
        $this->assertNotNull($assignment->fresh()->evidence->photo_before);

        $this->patch(route('cleaner.jobs.update', $assignment), [
            'status' => 'selesai',
            'photo_after' => UploadedFile::fake()->create('after.jpg', 10, 'image/jpeg'),
            'description' => 'Pekerjaan selesai.',
        ])->assertRedirect(route('cleaner.jobs.show', $assignment));
        $this->assertSame('completed', $order->fresh()->status);
        $this->assertSame('selesai', $assignment->fresh()->status);
    }

    public function test_student_can_edit_and_cancel_an_unverified_order(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $service = Service::create([
            'name' => 'Paket Awal',
            'description' => 'Pembersihan kamar.',
            'price' => 50000,
            'duration' => 60,
            'status' => true,
        ]);
        $order = Order::create([
            'user_id' => $student->id,
            'service_id' => $service->id,
            'order_date' => now()->addDay()->toDateString(),
            'order_time' => '10:00',
            'address' => 'Alamat lama',
            'status' => 'pending',
        ]);

        $this->actingAs($student)->put(route('mahasiswa.orders.update', $order), [
            'service_id' => $service->id,
            'order_date' => now()->addDays(2)->toDateString(),
            'order_time' => '11:00',
            'address' => 'Alamat baru',
            'notes' => 'Catatan.',
        ])->assertRedirect(route('mahasiswa.orders.show', $order));
        $this->assertSame('Alamat baru', $order->fresh()->address);

        $this->delete(route('mahasiswa.orders.destroy', $order))
            ->assertRedirect(route('mahasiswa.orders.index'));
        $this->assertSame('cancelled', $order->fresh()->status);
    }

    public function test_admin_can_manage_services_and_assign_a_verified_order(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $cleaner = User::factory()->create(['role' => 'cleaner']);

        $this->actingAs($admin)->post(route('admin.services.store'), [
            'name' => 'Paket Uji',
            'description' => 'Layanan uji.',
            'price' => 70000,
            'duration' => 60,
            'status' => '1',
        ])->assertRedirect(route('admin.services.index'));

        $service = Service::where('name', 'Paket Uji')->firstOrFail();
        $this->put(route('admin.services.update', $service), [
            'name' => 'Paket Diperbarui',
            'description' => 'Layanan uji yang diperbarui.',
            'price' => 80000,
            'duration' => 90,
            'status' => '1',
        ])->assertRedirect(route('admin.services.index'));
        $this->assertSame('Paket Diperbarui', $service->fresh()->name);

        $order = Order::create([
            'user_id' => $student->id,
            'service_id' => $service->id,
            'order_date' => now()->addDay()->toDateString(),
            'order_time' => '10:00',
            'address' => 'Asrama Telkom University',
            'status' => 'pending',
        ]);
        $this->patch(route('admin.orders.update', $order), ['status' => 'verified'])
            ->assertRedirect(route('admin.orders.show', $order));
        $this->post(route('admin.assignments.store'), [
            'order_id' => $order->id,
            'cleaner_id' => $cleaner->id,
        ])->assertRedirect(route('admin.assignments.index'));
        $assignment = Assignment::where('order_id', $order->id)->firstOrFail();
        $this->assertSame($cleaner->id, $assignment->cleaner_id);
        $this->get(route('admin.assignments.index'))
            ->assertOk()
            ->assertSee(route('admin.orders.show', $order))
            ->assertDontSee('Bukti');

        $this->from(route('admin.assignments.index'))
            ->delete(route('admin.assignments.destroy', $assignment))
            ->assertRedirect(route('admin.assignments.index'));
        $this->assertDatabaseMissing('assignments', ['id' => $assignment->id]);
        $this->assertSame('verified', $order->fresh()->status);

        $this->from(route('admin.services.index'))->delete(route('admin.services.destroy', $service))
            ->assertRedirect(route('admin.services.index'));
        $this->assertDatabaseHas('services', ['id' => $service->id]);
        $unusedService = Service::create([
            'name' => 'Paket Tanpa Pesanan',
            'description' => 'Layanan yang belum digunakan.',
            'price' => 10000,
            'duration' => 30,
            'status' => true,
        ]);
        $this->delete(route('admin.services.destroy', $unusedService))
            ->assertRedirect(route('admin.services.index'));
        $this->assertDatabaseMissing('services', ['id' => $unusedService->id]);
    }

    public function test_admin_can_view_only_a_cleaners_completed_jobs(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $cleaner = User::factory()->create(['role' => 'cleaner']);
        $completedService = Service::create([
            'name' => 'Layanan Selesai',
            'description' => 'Pekerjaan yang sudah selesai.',
            'price' => 50000,
            'duration' => 60,
            'status' => true,
        ]);
        $activeService = Service::create([
            'name' => 'Layanan Berjalan',
            'description' => 'Pekerjaan yang masih berjalan.',
            'price' => 50000,
            'duration' => 60,
            'status' => true,
        ]);
        $completedOrder = Order::create([
            'user_id' => $student->id,
            'service_id' => $completedService->id,
            'order_date' => now()->subDay()->toDateString(),
            'order_time' => '10:00',
            'address' => 'Alamat selesai',
            'status' => 'completed',
        ]);
        $activeOrder = Order::create([
            'user_id' => $student->id,
            'service_id' => $activeService->id,
            'order_date' => now()->toDateString(),
            'order_time' => '11:00',
            'address' => 'Alamat berjalan',
            'status' => 'in_progress',
        ]);
        Assignment::create([
            'order_id' => $completedOrder->id,
            'cleaner_id' => $cleaner->id,
            'accepted_at' => now()->subDay(),
            'completed_at' => now(),
            'status' => 'selesai',
        ]);
        Assignment::create([
            'order_id' => $activeOrder->id,
            'cleaner_id' => $cleaner->id,
            'accepted_at' => now(),
            'started_at' => now(),
            'status' => 'sedang_dikerjakan',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.cleaners.completed-jobs', $cleaner))
            ->assertOk()
            ->assertSee('Layanan Selesai')
            ->assertDontSee('Layanan Berjalan');

        $this->assertSame(1, $response->viewData('assignments')->total());
        $this->get(route('admin.cleaners.index'))
            ->assertOk()
            ->assertSee('1 selesai');

        $this->actingAs($student)
            ->get(route('admin.cleaners.completed-jobs', $cleaner))
            ->assertForbidden();
    }
}
