<?php

namespace Tests\Feature;

use App\Models\Favorite;
use App\Models\Service;
use App\Models\StudentAddress;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaAccountUiTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_add_and_remove_favorites_from_the_service_pages(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $service = $this->createService();

        $this->actingAs($student)
            ->get(route('mahasiswa.services.show', $service))
            ->assertOk()
            ->assertSee('Simpan ke Favorit');

        $this->actingAs($student)
            ->post(route('mahasiswa.favorites.store', $service))
            ->assertRedirect(route('mahasiswa.services.show', $service));

        $this->assertDatabaseHas('student_favorites', [
            'user_id' => $student->id,
            'service_id' => $service->id,
        ]);
        $this->actingAs($student)
            ->get(route('mahasiswa.favorites.index'))
            ->assertOk()
            ->assertSee('Layanan Favorit')
            ->assertSee($service->name);

        $this->actingAs($student)
            ->get(route('mahasiswa.services.show', $service))
            ->assertOk()
            ->assertSee('Hapus dari Favorit');

        $this->actingAs($student)
            ->delete(route('mahasiswa.favorites.destroy', $service))
            ->assertRedirect(route('mahasiswa.favorites.index'));

        $this->assertDatabaseCount('student_favorites', 0);
    }

    public function test_student_can_create_edit_and_delete_addresses_from_the_account_page(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($student)
            ->get(route('mahasiswa.addresses.index'))
            ->assertOk()
            ->assertSee('Alamat Tersimpan')
            ->assertSee('Tambah Alamat');

        $this->actingAs($student)->post(route('mahasiswa.addresses.store'), [
            'label' => 'Kos',
            'address' => 'Jl. Sukabirus No. 10',
        ])->assertRedirect(route('mahasiswa.addresses.index'));

        $address = StudentAddress::firstOrFail();
        $this->assertTrue($address->is_primary);
        $this->actingAs($student)
            ->get(route('mahasiswa.addresses.index'))
            ->assertOk()
            ->assertSee('Jl. Sukabirus No. 10');

        $this->actingAs($student)->patch(route('mahasiswa.addresses.update', $address), [
            'label' => 'Kos Baru',
            'address' => 'Jl. Sukabirus No. 12',
            'is_primary' => '1',
        ])->assertRedirect(route('mahasiswa.addresses.index'));

        $this->assertDatabaseHas('student_addresses', [
            'id' => $address->id,
            'label' => 'Kos Baru',
            'address' => 'Jl. Sukabirus No. 12',
        ]);

        $this->actingAs($student)
            ->delete(route('mahasiswa.addresses.destroy', $address))
            ->assertRedirect(route('mahasiswa.addresses.index'));
        $this->assertDatabaseCount('student_addresses', 0);
    }

    public function test_students_cannot_manage_another_students_favorites_or_addresses(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $otherStudent = User::factory()->create(['role' => 'mahasiswa']);
        $service = $this->createService();
        Favorite::create(['user_id' => $owner->id, 'service_id' => $service->id]);
        $address = StudentAddress::create([
            'user_id' => $owner->id,
            'label' => 'Kos',
            'address' => 'Alamat pemilik',
        ]);

        $this->actingAs($otherStudent)
            ->delete(route('mahasiswa.favorites.destroy', $service))
            ->assertNotFound();
        $this->actingAs($otherStudent)
            ->patch(route('mahasiswa.addresses.update', $address), [
                'label' => 'Diubah',
                'address' => 'Alamat lain',
            ])
            ->assertNotFound();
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
