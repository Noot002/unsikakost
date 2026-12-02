<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Kos;
use App\Models\Penghuni;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnsikaKostTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_only_verified_kos_in_catalog(): void
    {
        $verified = Kos::factory()->create(['name' => 'Kos Terverifikasi', 'village' => 'Sirnabaya']);
        $pending = Kos::factory()->pending()->create(['name' => 'Kos Menunggu', 'village' => 'Puseurjaya']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Kos Terverifikasi')
            ->assertDontSee('Kos Menunggu');

        $this->get(route('katalog.show', $verified))->assertOk();
        $this->get(route('katalog.show', $pending))->assertNotFound();
    }

    public function test_catalog_search_and_filters_work(): void
    {
        $melati = Kos::factory()->create([
            'name' => 'Kos Melati Sirnabaya',
            'village' => 'Sirnabaya',
            'category' => 'putri',
            'address' => 'Jl. Melati, Sirnabaya',
        ]);
        $anggrek = Kos::factory()->create([
            'name' => 'Kos Anggrek Puseurjaya',
            'village' => 'Puseurjaya',
            'category' => 'umum',
            'address' => 'Jl. Anggrek, Puseurjaya',
        ]);

        Kamar::factory()->for($melati)->create(['status' => 'kosong', 'price' => 800000]);
        Kamar::factory()->for($anggrek)->create(['status' => 'terisi', 'price' => 1500000]);

        $this->get('/?q=Melati')
            ->assertOk()
            ->assertSee('Kos Melati Sirnabaya')
            ->assertDontSee('Kos Anggrek Puseurjaya');

        $this->get('/?village=Puseurjaya')
            ->assertOk()
            ->assertSee('Kos Anggrek Puseurjaya')
            ->assertDontSee('Kos Melati Sirnabaya');

        $this->get('/?category=putri')
            ->assertOk()
            ->assertSee('Kos Melati Sirnabaya')
            ->assertDontSee('Kos Anggrek Puseurjaya');

        $this->get('/?status=kosong')
            ->assertOk()
            ->assertSee('Kos Melati Sirnabaya')
            ->assertDontSee('Kos Anggrek Puseurjaya');

        $this->get('/?max_price=900000')
            ->assertOk()
            ->assertSee('Kos Melati Sirnabaya')
            ->assertDontSee('Kos Anggrek Puseurjaya');
    }

    public function test_dashboard_redirects_by_role(): void
    {
        $mahasiswa = User::factory()->mahasiswa()->create();
        $pemilik = User::factory()->pemilik()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($mahasiswa)->get('/dashboard')->assertRedirect(route('riwayat.index'));
        $this->actingAs($pemilik)->get('/dashboard')->assertRedirect(route('pemilik.dashboard'));
        $this->actingAs($admin)->get('/dashboard')->assertRedirect(route('admin.verifikasi.index'));
    }

    public function test_role_boundaries_are_enforced(): void
    {
        $mahasiswa = User::factory()->mahasiswa()->create();
        $pemilik = User::factory()->pemilik()->create();

        $this->actingAs($mahasiswa)->get(route('pemilik.dashboard'))->assertForbidden();
        $this->actingAs($mahasiswa)->get(route('admin.verifikasi.index'))->assertForbidden();
        $this->actingAs($pemilik)->get(route('admin.verifikasi.index'))->assertForbidden();
    }

    public function test_owner_creates_pending_kos_and_admin_verifies_it(): void
    {
        $owner = User::factory()->pemilik()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($owner)->post(route('pemilik.kos.store'), [
            'name' => 'Kos Baru Pemilik',
            'category' => 'putra',
            'village' => 'Sukaharja',
            'address' => 'Jl. Baru No. 1, Sukaharja',
            'contact_masked' => '08xx-xxxx-xxxx',
        ])->assertRedirect(route('pemilik.kos.index'));

        $kos = Kos::where('name', 'Kos Baru Pemilik')->firstOrFail();

        $this->assertNull($kos->verified_at);
        $this->assertSame($owner->id, $kos->owner_id);
        $this->flushSession();
        $this->get('/')->assertDontSee('Kos Baru Pemilik');

        $this->actingAs($admin)->patch(route('admin.verifikasi.approve', $kos))->assertRedirect();
        $this->assertNotNull($kos->fresh()->verified_at);

        $this->flushSession();
        $this->get('/')->assertSee('Kos Baru Pemilik');
    }

    public function test_owner_cannot_change_another_owners_kos(): void
    {
        $owner = User::factory()->pemilik()->create();
        $other = User::factory()->pemilik()->create();
        $kos = Kos::factory()->for($other, 'owner')->create();

        $this->actingAs($owner)->get(route('pemilik.kos.edit', $kos))->assertForbidden();
        $this->actingAs($owner)->patch(route('pemilik.kos.kamar.status', [$kos, Kamar::factory()->for($kos)->create()]), [
            'status' => 'kosong',
        ])->assertForbidden();
    }

    public function test_kamar_validation_rejects_empty_duplicate_and_negative_price(): void
    {
        $owner = User::factory()->pemilik()->create();
        $kos = Kos::factory()->for($owner, 'owner')->create();

        $valid = [
            'number' => 'A-01',
            'type' => 'single',
            'price' => 800000,
            'facilities' => 'Kasur, lemari',
            'status' => 'kosong',
        ];

        $this->actingAs($owner)->post(route('pemilik.kos.kamar.store', $kos), $valid)
            ->assertRedirect(route('pemilik.kos.kamar.index', $kos));
        $this->assertDatabaseHas('kamar', ['kos_id' => $kos->id, 'number' => 'A-01', 'price' => 800000]);

        $kamar = Kamar::where('kos_id', $kos->id)->where('number', 'A-01')->firstOrFail();
        $this->actingAs($owner)->patch(route('pemilik.kos.kamar.status', [$kos, $kamar]), [
            'status' => 'terisi',
        ])->assertRedirect();
        $this->assertSame('terisi', $kamar->fresh()->status);

        $this->actingAs($owner)->post(route('pemilik.kos.kamar.store', $kos), $valid)
            ->assertSessionHasErrors('number');

        $this->actingAs($owner)->post(route('pemilik.kos.kamar.store', $kos), [
            'number' => '',
            'type' => 'single',
            'price' => 'abc',
            'status' => 'kosong',
        ])->assertSessionHasErrors(['number', 'price']);

        $this->actingAs($owner)->post(route('pemilik.kos.kamar.store', $kos), [
            'number' => 'A-02',
            'type' => 'single',
            'price' => -1,
            'status' => 'kosong',
        ])->assertSessionHasErrors('price');
    }

    public function test_penghuni_validation_rejects_invalid_nik_and_phone(): void
    {
        $owner = User::factory()->pemilik()->create();
        $kos = Kos::factory()->for($owner, 'owner')->create();
        $kamar = Kamar::factory()->for($kos)->create();

        $valid = [
            'name' => 'Penghuni Satu',
            'nik' => '3275010101000001',
            'phone' => '081234567890',
            'kamar_id' => $kamar->id,
        ];

        $this->actingAs($owner)->post(route('pemilik.penghuni.store'), $valid)
            ->assertRedirect(route('pemilik.penghuni.index'));
        $this->assertDatabaseHas('penghuni', ['nik' => '3275010101000001']);

        $this->actingAs($owner)->post(route('pemilik.penghuni.store'), [
            'name' => 'Penghuni Salah',
            'nik' => '12345',
            'phone' => '12345',
            'kamar_id' => $kamar->id,
        ])->assertSessionHasErrors(['nik', 'phone']);
    }

    public function test_rent_is_calculated_and_payment_can_be_marked_paid(): void
    {
        $owner = User::factory()->pemilik()->create();
        $tenant = User::factory()->mahasiswa()->create();
        $kos = Kos::factory()->for($owner, 'owner')->create();
        $kamar = Kamar::factory()->for($kos)->create(['price' => 800000]);
        $penghuni = Penghuni::factory()->for($kamar)->create(['user_id' => $tenant->id]);

        $this->actingAs($owner)->post(route('pemilik.transaksi.store'), [
            'penghuni_id' => $penghuni->id,
            'kamar_id' => $kamar->id,
            'jenis' => 'sewa',
            'periode' => now()->toDateString(),
            'durasi_bulan' => 3,
            'method' => 'transfer',
        ])->assertRedirect(route('pemilik.transaksi.index'));

        $transaksi = Transaksi::firstOrFail();
        $this->assertSame(2400000, $transaksi->amount);
        $this->assertSame('pending', $transaksi->status);

        $this->actingAs($owner)->patch(route('pemilik.transaksi.lunas', $transaksi))->assertRedirect();
        $this->assertSame('lunas', $transaksi->fresh()->status);
        $this->assertNotNull($transaksi->fresh()->paid_at);

        $this->actingAs($tenant)->get(route('riwayat.index'))
            ->assertOk()
            ->assertSee('Rp 2.400.000')
            ->assertSee('Lunas');
    }

    public function test_admin_verification_queue_lists_pending_kos(): void
    {
        $admin = User::factory()->admin()->create();
        Kos::factory()->pending()->create(['name' => 'Kos Antre Verifikasi']);

        $this->actingAs($admin)->get(route('admin.verifikasi.index'))
            ->assertOk()
            ->assertSee('Kos Antre Verifikasi');
    }

    public function test_owner_pages_render_with_data(): void
    {
        $owner = User::factory()->pemilik()->create();
        $kos = Kos::factory()->for($owner, 'owner')->create();
        $kamar = Kamar::factory()->for($kos)->create();
        $penghuni = Penghuni::factory()->for($kamar)->create();
        $transaksi = Transaksi::factory()->create([
            'penghuni_id' => $penghuni->id,
            'kamar_id' => $kamar->id,
            'jenis' => 'sewa',
            'amount' => 800000,
        ]);

        $this->actingAs($owner);

        $this->get(route('pemilik.dashboard'))->assertOk();
        $this->get(route('pemilik.kos.index'))->assertOk();
        $this->get(route('pemilik.kos.create'))->assertOk();
        $this->get(route('pemilik.kos.edit', $kos))->assertOk();
        $this->get(route('pemilik.kos.kamar.index', $kos))->assertOk();
        $this->get(route('pemilik.kos.kamar.create', $kos))->assertOk();
        $this->get(route('pemilik.kos.kamar.edit', [$kos, $kamar]))->assertOk();
        $this->get(route('pemilik.penghuni.index'))->assertOk();
        $this->get(route('pemilik.penghuni.create'))->assertOk();
        $this->get(route('pemilik.penghuni.edit', $penghuni))->assertOk();
        $this->get(route('pemilik.transaksi.index'))->assertOk();
        $this->get(route('pemilik.transaksi.create'))->assertOk();
        $this->get(route('pemilik.transaksi.edit', $transaksi))->assertOk();
        $this->get(route('profile.edit'))->assertOk();
    }

    public function test_admin_and_tenant_pages_render(): void
    {
        $admin = User::factory()->admin()->create();
        $tenant = User::factory()->mahasiswa()->create();

        $this->actingAs($admin)->get(route('admin.verifikasi.index'))->assertOk();
        $this->actingAs($tenant)->get(route('riwayat.index'))->assertOk();
    }
}
