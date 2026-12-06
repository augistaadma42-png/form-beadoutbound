<?php

namespace Tests\Feature;

use App\Enums\StatusPermintaan;
use App\Enums\TipeAktivitas;
use App\Filament\Pages\Dashboard;
use App\Filament\Pages\Pengaturan;
use App\Filament\Pages\RiwayatAktivitas;
use App\Filament\Resources\Admins\AdminResource;
use App\Filament\Resources\Admins\Pages\ManageAdmins;
use App\Filament\Resources\Lokasis\Pages\ManageLokasis;
use App\Filament\Resources\PermintaanOutbounds\Pages\ListPermintaanOutbounds;
use App\Filament\Resources\PermintaanOutbounds\Pages\ViewPermintaanOutbound;
use App\Filament\Widgets\LatestPermintaanTable;
use App\Filament\Widgets\PermintaanStatsOverview;
use App\Models\Lokasi;
use App\Models\PermintaanOutbound;
use App\Models\RiwayatAktivitas as RiwayatAktivitasModel;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel('admin');
    }

    protected function createAdminUser(array $attributes = []): User
    {
        $user = User::factory()->create($attributes);
        $user->forceFill(['is_admin' => true])->save();

        return $user->fresh();
    }

    public function test_unauthenticated_users_are_redirected_to_admin_login(): void
    {
        $lokasi = Lokasi::create(['nama_lokasi' => 'Surabaya']);
        $permintaan = PermintaanOutbound::create([
            'nama' => 'Budi Santoso',
            'perusahaan' => 'PT Maju Jaya',
            'whatsapp' => '081234567890',
            'jumlah_peserta' => 30,
        ]);
        $permintaan->lokasis()->sync([$lokasi->id]);

        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/permintaan')->assertRedirect('/admin/login');
        $this->get('/admin/permintaan/' . $permintaan->id)->assertRedirect('/admin/login');
        $this->get('/admin/lokasi')->assertRedirect('/admin/login');
        $this->get('/admin/pengaturan')->assertRedirect('/admin/login');
    }

    public function test_non_admin_user_cannot_access_admin_panel(): void
    {
        $nonAdmin = User::factory()->create();

        $this->actingAs($nonAdmin);

        $this->get('/admin')->assertForbidden();
        $this->get('/admin/permintaan')->assertForbidden();
        $this->get('/admin/lokasi')->assertForbidden();
        $this->get('/admin/pengaturan')->assertForbidden();
    }

    public function test_make_filament_user_command_creates_admin_with_panel_access(): void
    {
        $this->artisan('make:filament-user', [
            '--name' => 'Admin BeAD',
            '--email' => 'admin-test@bead.test',
            '--password' => 'Secret1234!',
            '--panel' => 'admin',
        ])->assertSuccessful();

        $user = User::where('email', 'admin-test@bead.test')->firstOrFail();

        $this->assertTrue($user->is_admin);
        $this->assertTrue($user->canAccessPanel(Filament::getPanel('admin')));
    }

    public function test_admin_can_render_all_dashboard_pages(): void
    {
        $admin = $this->createAdminUser(['name' => 'Admin Utama']);
        $lokasi = Lokasi::create(['nama_lokasi' => 'Kediri']);
        $permintaan = PermintaanOutbound::create([
            'nama' => 'Siti Aminah',
            'perusahaan' => 'CV Nusantara',
            'whatsapp' => '081298765432',
            'jumlah_peserta' => 45,
        ]);
        $permintaan->lokasis()->sync([$lokasi->id]);

        $this->actingAs($admin);

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Data Permintaan')
            ->assertSee('Lokasi')
            ->assertSee('Pengaturan');

        $this->get('/admin/permintaan')->assertOk()->assertSee('Siti Aminah');
        $this->get('/admin/permintaan/' . $permintaan->id)->assertOk()->assertSee('CV Nusantara');
        $this->get('/admin/lokasi')->assertOk()->assertSee('Kediri');
        $this->get('/admin/pengaturan')->assertOk()->assertSee('Admin Utama');
    }

    public function test_dashboard_widgets_reflect_dynamic_database_statistics(): void
    {
        $admin = $this->createAdminUser();
        $this->actingAs($admin);

        PermintaanOutbound::create([
            'nama' => 'Pemohon Baru',
            'perusahaan' => 'PT Satu',
            'whatsapp' => '081111111111',
            'jumlah_peserta' => 10,
            'status' => StatusPermintaan::Baru,
            'tanggal_mulai' => '2026-12-10',
            'tanggal_selesai' => '2026-12-11',
        ]);
        PermintaanOutbound::create([
            'nama' => 'Pemohon Diskusi',
            'perusahaan' => 'PT Dua',
            'whatsapp' => '082222222222',
            'jumlah_peserta' => 20,
            'status' => StatusPermintaan::Diskusi,
        ]);
        PermintaanOutbound::create([
            'nama' => 'Pemohon Deal',
            'perusahaan' => 'PT Tiga',
            'whatsapp' => '083333333333',
            'jumlah_peserta' => 30,
            'status' => StatusPermintaan::Deal,
        ]);
        PermintaanOutbound::create([
            'nama' => 'Pemohon Tidak Deal',
            'perusahaan' => 'PT Empat',
            'whatsapp' => '084444444444',
            'jumlah_peserta' => 40,
            'status' => StatusPermintaan::TidakDeal,
        ]);

        Livewire::test(PermintaanStatsOverview::class)
            ->assertSee('Total Permintaan')
            ->assertSee('4')
            ->assertSee('Permintaan Baru')
            ->assertSee('Permintaan Diskusi')
            ->assertSee('Permintaan Deal')
            ->assertSee('Permintaan Tidak Deal');

        Livewire::test(LatestPermintaanTable::class)
            ->assertSee('Permintaan Masuk Terbaru')
            ->assertSee('Rencana Tanggal Mulai')
            ->assertSee('Rencana Tanggal Selesai')
            ->assertSee('10 Des 2026')
            ->assertSee('11 Des 2026')
            ->assertSee('Pemohon Baru')
            ->assertSee('Pemohon Tidak Deal')
            ->assertActionDoesNotExist('detail');
    }

    public function test_sidebar_uses_high_contrast_btn_styles_for_all_four_menus(): void
    {
        $admin = $this->createAdminUser();
        $this->actingAs($admin);

        $this->get('/admin')
            ->assertOk()
            ->assertSee('.fi-sidebar-item-btn', false)
            ->assertSee('Dashboard')
            ->assertSee('Data Permintaan')
            ->assertSee('Lokasi')
            ->assertSee('Pengaturan');
    }

    public function test_data_permintaan_supports_search_filters_and_status_updates(): void
    {
        $admin = $this->createAdminUser();
        $this->actingAs($admin);

        $lokasi = Lokasi::create(['nama_lokasi' => 'Surabaya']);
        $lokasiKediri = Lokasi::create(['nama_lokasi' => 'Kediri']);

        $baru = PermintaanOutbound::create([
            'nama' => 'Andi Wijaya',
            'perusahaan' => 'PT Cahaya Abadi',
            'whatsapp' => '081234567890',
            'jumlah_peserta' => 50,
            'status' => StatusPermintaan::Baru,
            'tanggal_mulai' => '2026-12-10',
            'tanggal_selesai' => '2026-12-12',
        ]);
        $baru->lokasis()->sync([$lokasi->id]);

        $deal = PermintaanOutbound::create([
            'nama' => 'Rina Kartika',
            'perusahaan' => 'PT Bintang Timur',
            'whatsapp' => '+62 856-0778-3849',
            'jumlah_peserta' => 25,
            'status' => StatusPermintaan::Deal,
            'tanggal_mulai' => '2026-12-20',
            'tanggal_selesai' => '2026-12-21',
        ]);
        $deal->forceFill(['created_at' => now()->subDays(5)])->save();
        $deal->lokasis()->sync([$lokasiKediri->id]);

        // WhatsApp formatting verification
        $this->assertSame('https://wa.me/6281234567890', $baru->whatsapp_url);
        $this->assertSame('https://wa.me/6285607783849', $deal->whatsapp_url);

        // Search by nama, perusahaan, and lokasi (partial & case-insensitive), plus verify date columns and no Detail action
        Livewire::test(ListPermintaanOutbounds::class)
            ->assertActionDoesNotExist('view')
            ->assertSee('10 Des 2026')
            ->assertSee('12 Des 2026')
            ->assertCanSeeTableRecords([$baru, $deal])
            ->searchTable('andi')
            ->assertCanSeeTableRecords([$baru])
            ->assertCanNotSeeTableRecords([$deal])
            ->searchTable('Cahaya Abadi')
            ->assertCanSeeTableRecords([$baru])
            ->assertCanNotSeeTableRecords([$deal])
            ->searchTable('ked')
            ->assertCanSeeTableRecords([$deal])
            ->assertCanNotSeeTableRecords([$baru])
            ->searchTable('surabaya')
            ->assertCanSeeTableRecords([$baru])
            ->assertCanNotSeeTableRecords([$deal])
            ->searchTable()
            ->filterTable('status', StatusPermintaan::Deal->value)
            ->assertCanSeeTableRecords([$deal])
            ->assertCanNotSeeTableRecords([$baru])
            ->resetTableFilters()
            ->filterTable('tanggal_masuk', [
                'dari_tanggal' => now()->toDateString(),
                'sampai_tanggal' => now()->toDateString(),
            ])
            ->assertCanSeeTableRecords([$baru])
            ->assertCanNotSeeTableRecords([$deal]);

        // Update status from table action
        Livewire::test(ListPermintaanOutbounds::class)
            ->callAction(TestAction::make('ubahStatus')->table($baru), data: [
                'status' => StatusPermintaan::Diskusi->value,
            ])
            ->assertNotified();

        $this->assertSame(StatusPermintaan::Diskusi, $baru->fresh()->status);

        // Update status from detail page header action (route preserved) and verify dates in d M Y format
        Livewire::test(ViewPermintaanOutbound::class, ['record' => $baru->getRouteKey()])
            ->assertSee('Andi Wijaya')
            ->assertSee('PT Cahaya Abadi')
            ->assertSee('10 Des 2026')
            ->assertSee('12 Des 2026')
            ->assertSee('https://wa.me/6281234567890')
            ->callAction('ubahStatus', data: [
                'status' => StatusPermintaan::Deal->value,
            ])
            ->assertNotified();

        $this->assertSame(StatusPermintaan::Deal, $baru->fresh()->status);
    }

    public function test_delete_action_is_only_available_for_tidak_deal_and_cleans_pivot_safely(): void
    {
        $admin = $this->createAdminUser();
        $nonAdmin = User::factory()->create();
        $lokasi = Lokasi::create(['nama_lokasi' => 'Tulungagung']);

        $baru = PermintaanOutbound::create([
            'nama' => 'Status Baru',
            'perusahaan' => 'PT A',
            'whatsapp' => '081111111111',
            'jumlah_peserta' => 10,
            'status' => StatusPermintaan::Baru,
        ]);
        $diskusi = PermintaanOutbound::create([
            'nama' => 'Status Diskusi',
            'perusahaan' => 'PT B',
            'whatsapp' => '082222222222',
            'jumlah_peserta' => 15,
            'status' => StatusPermintaan::Diskusi,
        ]);
        $deal = PermintaanOutbound::create([
            'nama' => 'Status Deal',
            'perusahaan' => 'PT C',
            'whatsapp' => '083333333333',
            'jumlah_peserta' => 20,
            'status' => StatusPermintaan::Deal,
        ]);
        $tidakDeal = PermintaanOutbound::create([
            'nama' => 'Status Tidak Deal',
            'perusahaan' => 'PT D',
            'whatsapp' => '084444444444',
            'jumlah_peserta' => 25,
            'status' => StatusPermintaan::TidakDeal,
        ]);

        foreach ([$baru, $diskusi, $deal, $tidakDeal] as $record) {
            $record->lokasis()->sync([$lokasi->id]);
        }

        // Authorization policy checks
        $this->assertFalse($nonAdmin->can('delete', $tidakDeal));
        $this->assertFalse($admin->can('delete', $baru));
        $this->assertFalse($admin->can('delete', $diskusi));
        $this->assertFalse($admin->can('delete', $deal));
        $this->assertTrue($admin->can('delete', $tidakDeal));

        $this->actingAs($admin);

        Livewire::test(ListPermintaanOutbounds::class)
            ->assertActionHidden(TestAction::make('delete')->table($baru))
            ->assertActionHidden(TestAction::make('delete')->table($diskusi))
            ->assertActionHidden(TestAction::make('delete')->table($deal))
            ->assertActionVisible(TestAction::make('delete')->table($tidakDeal))
            ->callAction(TestAction::make('delete')->table($tidakDeal))
            ->assertNotified();

        $this->assertDatabaseMissing('permintaan_outbounds', ['id' => $tidakDeal->id]);
        $this->assertDatabaseMissing('lokasi_permintaan_outbound', ['permintaan_outbound_id' => $tidakDeal->id]);

        // Other records and their pivot rows remain intact
        $this->assertDatabaseHas('permintaan_outbounds', ['id' => $baru->id]);
        $this->assertDatabaseHas('permintaan_outbounds', ['id' => $diskusi->id]);
        $this->assertDatabaseHas('permintaan_outbounds', ['id' => $deal->id]);
        $this->assertSame(3, DB::table('lokasi_permintaan_outbound')->count());
    }

    public function test_edit_action_updates_only_allowed_fields_with_validation_and_reflects_on_detail_page(): void
    {
        $admin = $this->createAdminUser();
        $nonAdmin = User::factory()->create();
        $lokasi = Lokasi::create(['nama_lokasi' => 'Surabaya']);

        $permintaan = PermintaanOutbound::create([
            'nama' => 'Hendra Kusuma',
            'perusahaan' => 'PT Sinar Terang',
            'whatsapp' => '081234567890',
            'jumlah_peserta' => 20,
            'status' => StatusPermintaan::Baru,
            'tanggal_mulai' => null,
            'tanggal_selesai' => null,
        ]);
        $permintaan->lokasis()->sync([$lokasi->id]);

        $this->assertFalse($nonAdmin->can('update', $permintaan));
        $this->assertTrue($admin->can('update', $permintaan));

        $this->actingAs($admin);

        // Validation: jumlah_peserta < 1 and tanggal_selesai < tanggal_mulai
        Livewire::test(ListPermintaanOutbounds::class)
            ->callAction(TestAction::make('edit')->table($permintaan), data: [
                'jumlah_peserta' => 0,
                'tanggal_mulai' => '2026-12-15',
                'tanggal_selesai' => '2026-12-14',
            ])
            ->assertHasActionErrors(['jumlah_peserta', 'tanggal_selesai']);

        // Valid edit including completing previously null dates and attempting tampered read-only fields
        Livewire::test(ListPermintaanOutbounds::class)
            ->assertActionVisible(TestAction::make('edit')->table($permintaan))
            ->callAction(TestAction::make('edit')->table($permintaan), data: [
                'nama' => 'Nama Diubah Paksa',
                'perusahaan' => 'Perusahaan Diubah Paksa',
                'whatsapp' => '089999999999',
                'status' => StatusPermintaan::Deal->value,
                'jumlah_peserta' => 45,
                'tanggal_mulai' => '2026-12-15',
                'tanggal_selesai' => '2026-12-17',
            ])
            ->assertHasNoActionErrors()
            ->assertNotified()
            ->assertSee('45 orang')
            ->assertSee('15 Des 2026')
            ->assertSee('17 Des 2026');

        $fresh = $permintaan->fresh();
        $this->assertSame(45, $fresh->jumlah_peserta);
        $this->assertSame('2026-12-15', $fresh->tanggal_mulai->toDateString());
        $this->assertSame('2026-12-17', $fresh->tanggal_selesai->toDateString());
        $this->assertSame('Hendra Kusuma', $fresh->nama);
        $this->assertSame('PT Sinar Terang', $fresh->perusahaan);
        $this->assertSame('081234567890', $fresh->whatsapp);
        $this->assertSame(StatusPermintaan::Baru, $fresh->status);

        // Detail page shows updated data and supports the same Edit action
        Livewire::test(ViewPermintaanOutbound::class, ['record' => $permintaan->getRouteKey()])
            ->assertSee('45 orang')
            ->assertSee('15 Des 2026')
            ->assertSee('17 Des 2026')
            ->callAction('edit', data: [
                'jumlah_peserta' => 60,
                'tanggal_mulai' => '2026-12-15',
                'tanggal_selesai' => '2026-12-18',
            ])
            ->assertHasNoActionErrors()
            ->assertNotified()
            ->assertSee('60 orang')
            ->assertSee('18 Des 2026');

        $this->assertSame(60, $permintaan->fresh()->jumlah_peserta);
        $this->assertSame('2026-12-18', $permintaan->fresh()->tanggal_selesai->toDateString());
    }

    public function test_riwayat_aktivitas_records_all_events_and_persists_after_deletion(): void
    {
        $admin = $this->createAdminUser(['name' => 'Admin Riwayat']);
        $nonAdmin = User::factory()->create();
        $lokasi = Lokasi::create(['nama_lokasi' => 'Surabaya']);

        // Unauthenticated & non-admin protection
        $this->get('/admin/riwayat-aktivitas')->assertRedirect('/admin/login');
        $this->actingAs($nonAdmin)->get('/admin/riwayat-aktivitas')->assertForbidden();

        // 1. Public request creation (no admin logged in)
        auth()->logout();
        $permintaanA = PermintaanOutbound::create([
            'nama' => 'Budi Santoso',
            'perusahaan' => 'PT Maju Bersama',
            'whatsapp' => '081234567890',
            'jumlah_peserta' => 25,
            'status' => StatusPermintaan::Baru,
        ]);
        $permintaanA->lokasis()->sync([$lokasi->id]);

        $permintaanB = PermintaanOutbound::create([
            'nama' => 'Sari Indah',
            'perusahaan' => 'CV Sejahtera',
            'whatsapp' => '081299998888',
            'jumlah_peserta' => 15,
            'status' => StatusPermintaan::Baru,
        ]);

        $this->assertDatabaseHas('riwayat_aktivitas', [
            'permintaan_outbound_id' => $permintaanA->id,
            'tipe' => TipeAktivitas::PermintaanBaru->value,
            'judul' => 'Permintaan Outbound Baru',
            'perusahaan' => 'PT Maju Bersama',
            'admin_name' => null,
        ]);

        $this->actingAs($admin);

        // 2. Edit data permintaan
        Livewire::test(ListPermintaanOutbounds::class)
            ->callAction(TestAction::make('edit')->table($permintaanA), data: [
                'jumlah_peserta' => 40,
                'tanggal_mulai' => '2026-12-20',
                'tanggal_selesai' => '2026-12-22',
            ])
            ->assertHasNoActionErrors();

        $this->assertDatabaseHas('riwayat_aktivitas', [
            'permintaan_outbound_id' => $permintaanA->id,
            'tipe' => TipeAktivitas::DataDiperbarui->value,
            'judul' => 'Data Permintaan Diperbarui',
            'admin_name' => 'Admin Riwayat',
        ]);

        // 3. Update status to Tidak Deal
        Livewire::test(ListPermintaanOutbounds::class)
            ->callAction(TestAction::make('ubahStatus')->table($permintaanA), data: [
                'status' => StatusPermintaan::TidakDeal->value,
            ]);

        $this->assertDatabaseHas('riwayat_aktivitas', [
            'permintaan_outbound_id' => $permintaanA->id,
            'tipe' => TipeAktivitas::StatusDiperbarui->value,
            'judul' => 'Status Permintaan Diperbarui',
            'keterangan' => 'Status permintaan PT Maju Bersama berubah dari Baru menjadi Tidak Deal.',
            'admin_name' => 'Admin Riwayat',
        ]);

        // Detail page of permintaanB only shows permintaanB's activity, not permintaanA's
        Livewire::test(ViewPermintaanOutbound::class, ['record' => $permintaanB->getRouteKey()])
            ->assertSee('Riwayat Aktivitas')
            ->assertSee('CV Sejahtera mengirimkan permintaan outbound.')
            ->assertDontSee('PT Maju Bersama');

        // 4. Delete permintaanA and verify all its history persists with snapshot fields
        Livewire::test(ListPermintaanOutbounds::class)
            ->callAction(TestAction::make('delete')->table($permintaanA));

        $this->assertDatabaseMissing('permintaan_outbounds', ['id' => $permintaanA->id]);
        $this->assertDatabaseHas('riwayat_aktivitas', [
            'tipe' => TipeAktivitas::PermintaanDihapus->value,
            'judul' => 'Permintaan Dihapus',
            'nama_pemohon' => 'Budi Santoso',
            'perusahaan' => 'PT Maju Bersama',
            'admin_name' => 'Admin Riwayat',
        ]);
        $this->assertSame(
            4,
            RiwayatAktivitasModel::where('perusahaan', 'PT Maju Bersama')->count()
        );

        // Main Riwayat Aktivitas page renders all activities newest first
        $this->get('/admin/riwayat-aktivitas')
            ->assertOk()
            ->assertSee('Riwayat Aktivitas')
            ->assertSee('Permintaan Dihapus')
            ->assertSee('Status Permintaan Diperbarui')
            ->assertSee('Data Permintaan Diperbarui')
            ->assertSee('Permintaan Outbound Baru');

        $latest = RiwayatAktivitasModel::orderByDesc('created_at')->orderByDesc('id')->first();
        $this->assertSame(TipeAktivitas::PermintaanDihapus, $latest->tipe);
    }

    public function test_manajemen_admin_crud_security_and_riwayat_integration(): void
    {
        $admin = $this->createAdminUser(['name' => 'Admin Utama', 'email' => 'utama@bead.test']);
        $nonAdmin = User::factory()->create(['name' => 'User Biasa', 'email' => 'biasa@bead.test']);

        // Auth protection
        $this->get('/admin/manajemen-admin')->assertRedirect('/admin/login');
        $this->actingAs($nonAdmin)->get('/admin/manajemen-admin')->assertForbidden();

        $this->actingAs($admin);

        // Sidebar order check: Riwayat Aktivitas -> Manajemen Admin -> Pengaturan
        $response = $this->get('/admin/manajemen-admin')->assertOk();
        $sidebarHtml = strstr($response->getContent(), '<aside') ?: $response->getContent();
        $this->assertTrue(
            strpos($sidebarHtml, 'Riwayat Aktivitas') < strpos($sidebarHtml, 'Manajemen Admin')
            && strpos($sidebarHtml, 'Manajemen Admin') < strpos($sidebarHtml, 'Pengaturan')
        );

        // Only admin accounts are shown, and sole admin cannot delete self
        $this->assertFalse(AdminResource::canDelete($admin));

        Livewire::test(ManageAdmins::class)
            ->assertCanSeeTableRecords([$admin])
            ->assertCanNotSeeTableRecords([$nonAdmin])
            ->assertActionHidden(TestAction::make('delete')->table($admin));

        // Create validation: duplicate email & mismatched password
        Livewire::test(ManageAdmins::class)
            ->callAction('create', data: [
                'name' => 'Admin Baru',
                'email' => 'utama@bead.test',
                'password' => 'Password123',
                'password_confirmation' => 'Mismatch123',
            ])
            ->assertHasActionErrors(['email', 'password']);

        // Create new admin
        Livewire::test(ManageAdmins::class)
            ->callAction('create', data: [
                'name' => 'Admin Kedua',
                'email' => 'kedua@bead.test',
                'password' => 'SecretPass123',
                'password_confirmation' => 'SecretPass123',
            ])
            ->assertHasNoActionErrors()
            ->assertNotified();

        $adminKedua = User::where('email', 'kedua@bead.test')->firstOrFail();
        $this->assertTrue($adminKedua->is_admin);
        $this->assertNotSame('SecretPass123', $adminKedua->password);
        $this->assertTrue(Hash::check('SecretPass123', $adminKedua->password));
        $this->assertTrue($adminKedua->canAccessPanel(Filament::getPanel('admin')));

        // Edit admin without changing password preserves old password
        Livewire::test(ManageAdmins::class)
            ->callAction(TestAction::make('edit')->table($adminKedua), data: [
                'name' => 'Admin Kedua Updated',
                'email' => 'kedua-updated@bead.test',
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertHasNoActionErrors()
            ->assertNotified();

        $adminKedua->refresh();
        $this->assertSame('Admin Kedua Updated', $adminKedua->name);
        $this->assertSame('kedua-updated@bead.test', $adminKedua->email);
        $this->assertTrue(Hash::check('SecretPass123', $adminKedua->password));

        // Edit admin with new password hashes the new password
        Livewire::test(ManageAdmins::class)
            ->callAction(TestAction::make('edit')->table($adminKedua), data: [
                'name' => 'Admin Kedua Updated',
                'email' => 'kedua-updated@bead.test',
                'password' => 'NewSecret456',
                'password_confirmation' => 'NewSecret456',
            ])
            ->assertHasNoActionErrors()
            ->assertNotified();

        $this->assertTrue(Hash::check('NewSecret456', $adminKedua->fresh()->password));

        // New admin can access all pages and actions record their name in Riwayat Aktivitas
        $permintaan = PermintaanOutbound::create([
            'nama' => 'Test Pemohon',
            'perusahaan' => 'PT Integrasi',
            'whatsapp' => '081234567890',
            'jumlah_peserta' => 10,
            'status' => StatusPermintaan::Baru,
        ]);

        auth()->logout();
        $this->flushSession();

        // New admin logs in through /admin/login and accesses all pages
        Livewire::test(\Filament\Auth\Pages\Login::class)
            ->fillForm([
                'email' => 'kedua-updated@bead.test',
                'password' => 'NewSecret456',
            ])
            ->call('authenticate')
            ->assertHasNoFormErrors();

        $this->assertAuthenticatedAs($adminKedua->fresh());
        $this->get('/admin')->assertOk();
        $this->get('/admin/permintaan')->assertOk();
        $this->get('/admin/lokasi')->assertOk();
        $this->get('/admin/riwayat-aktivitas')->assertOk();
        $this->get('/admin/manajemen-admin')->assertOk();
        $this->get('/admin/pengaturan')->assertOk();

        Livewire::test(ListPermintaanOutbounds::class)
            ->callAction(TestAction::make('ubahStatus')->table($permintaan), data: [
                'status' => StatusPermintaan::Diskusi->value,
            ]);

        $this->assertDatabaseHas('riwayat_aktivitas', [
            'permintaan_outbound_id' => $permintaan->id,
            'tipe' => TipeAktivitas::StatusDiperbarui->value,
            'admin_name' => 'Admin Kedua Updated',
        ]);

        // Delete other admin succeeds when >= 2 admins exist, but self-delete stays blocked
        auth()->logout();
        $this->flushSession();
        $this->actingAs($admin);
        $this->assertTrue(AdminResource::canDelete($adminKedua));
        $this->assertFalse(AdminResource::canDelete($admin));

        Livewire::test(ManageAdmins::class)
            ->assertActionVisible(TestAction::make('delete')->table($adminKedua))
            ->assertActionHidden(TestAction::make('delete')->table($admin))
            ->callAction(TestAction::make('delete')->table($adminKedua))
            ->assertNotified();

        $this->assertDatabaseMissing('users', ['id' => $adminKedua->id]);
        $this->assertFalse(AdminResource::canDelete($admin));
    }

    public function test_lokasi_crud_reflects_in_registration_form(): void
    {
        $admin = $this->createAdminUser();
        $this->actingAs($admin);

        // Create location
        Livewire::test(ManageLokasis::class)
            ->callAction('create', data: [
                'nama_lokasi' => 'Batu Malang',
            ])
            ->assertHasNoActionErrors()
            ->assertNotified();

        $lokasi = Lokasi::where('nama_lokasi', 'Batu Malang')->firstOrFail();

        $this->get('/hit-form')->assertOk()->assertSee('Batu Malang');

        // Edit location
        Livewire::test(ManageLokasis::class)
            ->callAction(TestAction::make('edit')->table($lokasi), data: [
                'nama_lokasi' => 'Kota Batu',
            ])
            ->assertHasNoActionErrors()
            ->assertNotified();

        $this->assertDatabaseHas('lokasis', ['id' => $lokasi->id, 'nama_lokasi' => 'Kota Batu']);
        $this->get('/hit-form')->assertOk()->assertSee('Kota Batu')->assertDontSee('Batu Malang');

        // Delete location
        Livewire::test(ManageLokasis::class)
            ->callAction(TestAction::make('delete')->table($lokasi))
            ->assertNotified();

        $this->assertDatabaseMissing('lokasis', ['id' => $lokasi->id]);
        $this->get('/hit-form')->assertOk()->assertDontSee('Kota Batu');
    }

    public function test_pengaturan_updates_name_password_and_logs_out(): void
    {
        $admin = $this->createAdminUser([
            'name' => 'Admin Lama',
            'password' => Hash::make('OldPassword123'),
        ]);
        $this->actingAs($admin);

        // Update name
        Livewire::test(Pengaturan::class)
            ->fillForm([
                'name' => 'Admin Baru',
            ], 'profileForm')
            ->call('updateName')
            ->assertHasNoFormErrors([], 'profileForm')
            ->assertNotified();

        $this->assertSame('Admin Baru', $admin->fresh()->name);

        // Wrong current password fails validation
        Livewire::test(Pengaturan::class)
            ->fillForm([
                'current_password' => 'WrongPassword',
                'new_password' => 'NewPassword123',
                'new_password_confirmation' => 'NewPassword123',
            ], 'passwordForm')
            ->call('updatePassword')
            ->assertHasFormErrors(['current_password'], 'passwordForm');

        // Valid password change updates hash
        Livewire::test(Pengaturan::class)
            ->fillForm([
                'current_password' => 'OldPassword123',
                'new_password' => 'NewPassword123',
                'new_password_confirmation' => 'NewPassword123',
            ], 'passwordForm')
            ->call('updatePassword')
            ->assertHasNoFormErrors([], 'passwordForm')
            ->assertNotified();

        $this->assertTrue(Hash::check('NewPassword123', $admin->fresh()->password));

        // Logout redirects to login
        Livewire::test(Pengaturan::class)
            ->call('logout')
            ->assertRedirect('/admin/login');

        $this->assertGuest();
    }
}
