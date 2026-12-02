<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminPengajuanDispositionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('unit', function (Blueprint $table): void {
            $table->id();
            $table->string('nama_unit');
        });

        Schema::create('layanan', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('id_unit');
            $table->string('nama_layanan');
        });

        Schema::create('pengajuan', function (Blueprint $table): void {
            $table->id();
            $table->string('nomor_tiket');
            $table->unsignedBigInteger('id_pengguna');
            $table->unsignedBigInteger('id_layanan');
            $table->unsignedBigInteger('id_unit')->nullable();
            $table->unsignedBigInteger('id_admin_fo')->nullable();
            $table->string('subjek');
            $table->text('deskripsi');
            $table->string('status');
            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diperbarui_pada')->nullable();
            $table->timestamp('tanggal_selesai')->nullable();
        });

        Schema::create('admin', function (Blueprint $table): void {
            $table->id();
            $table->string('nama_lengkap_gelar');
            $table->string('email');
            $table->string('kata_sandi');
            $table->string('nip');
            $table->string('peran');
            $table->unsignedBigInteger('id_unit');
        });

        Schema::create('disposisi_pengajuan', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('id_pengajuan');
            $table->unsignedBigInteger('id_unit_tujuan');
            $table->unsignedBigInteger('id_admin_pengirim');
            $table->unsignedBigInteger('id_admin_tujuan');
            $table->text('catatan_disposisi')->nullable();
            $table->string('status_disposisi');
            $table->timestamp('tanggal_disposisi')->nullable();
            $table->timestamp('diperbarui_pada')->nullable();
        });

        Schema::create('riwayat_pengajuan', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('id_pengajuan');
            $table->string('status_sebelumnya')->nullable();
            $table->string('status_baru');
            $table->string('judul_status');
            $table->text('deskripsi');
            $table->string('nama_aktor');
            $table->unsignedBigInteger('id_admin')->nullable();
            $table->timestamp('dibuat_pada')->nullable();
        });
    }

    public function test_admin_ult_can_dispose_a_new_application_to_the_service_unit(): void
    {
        $adminUlt = $this->createAdmin('ult@example.com', 'admin_ult', 1);
        $adminUnit = $this->createAdmin('unit@example.com', 'admin_unit', 2);
        $this->createTestApplication(2, 'baru');

        $this->actingAs($adminUlt, 'admin')
            ->get(route('admin.pengajuan.index'))
            ->assertOk()
            ->assertSee('text-bg-danger me-3">1</span>', false);

        $response = $this->actingAs($adminUlt, 'admin')
            ->postJson(route('admin.pengajuan.disposisi', 1), [
                'id_unit_tujuan' => 1,
                'id_admin_tujuan' => $adminUnit->id,
                'catatan_disposisi' => 'Mohon diproses.',
            ]);

        $response->assertOk()
            ->assertJson(['message' => 'Pengajuan berhasil didisposisikan.']);
        $this->assertDatabaseHas('pengajuan', [
            'id' => 1,
            'status' => 'didisposisikan',
            'id_unit' => 2,
        ]);
        $this->assertDatabaseHas('disposisi_pengajuan', [
            'id_pengajuan' => 1,
            'id_unit_tujuan' => 2,
            'id_admin_tujuan' => $adminUnit->id,
        ]);
        $this->assertDatabaseHas('riwayat_pengajuan', [
            'id_pengajuan' => 1,
            'status_baru' => 'didisposisikan',
        ]);

        $this->actingAs($adminUlt, 'admin')
            ->get(route('admin.pengajuan.index'))
            ->assertOk()
            ->assertDontSee('text-bg-danger me-3">1</span>', false);
    }

    public function test_disposition_rejects_an_admin_from_another_unit_and_duplicate_disposition(): void
    {
        $adminUlt = $this->createAdmin('ult@example.com', 'admin_ult', 1);
        $wrongAdmin = $this->createAdmin('wrong@example.com', 'admin_unit', 3);
        $this->createTestApplication(2, 'baru');

        $this->actingAs($adminUlt, 'admin')
            ->postJson(route('admin.pengajuan.disposisi', 1), [
                'id_admin_tujuan' => $wrongAdmin->id,
            ])
            ->assertStatus(422);

        $rightAdmin = $this->createAdmin('right@example.com', 'admin_unit', 2);
        $this->actingAs($adminUlt, 'admin')
            ->postJson(route('admin.pengajuan.disposisi', 1), [
                'id_admin_tujuan' => $rightAdmin->id,
            ])
            ->assertOk();

        $this->actingAs($adminUlt, 'admin')
            ->postJson(route('admin.pengajuan.disposisi', 1), [
                'id_admin_tujuan' => $rightAdmin->id,
            ])
            ->assertStatus(409);
    }

    public function test_admin_unit_list_and_detail_are_limited_to_their_service_unit(): void
    {
        $adminUnit = $this->createAdmin('unit@example.com', 'admin_unit', 2);
        $this->createTestApplication(2, 'didisposisikan');
        $this->createTestApplication(3, 'didisposisikan', 2);

        $this->actingAs($adminUnit, 'admin')
            ->get(route('admin.pengajuan.index'))
            ->assertOk()
            ->assertSee('ULT-2026-000001')
            ->assertDontSee('ULT-2026-000002')
            ->assertDontSee('Semua Unit Pelaksana')
            ->assertDontSee('Unit Saya');

        $this->actingAs($adminUnit, 'admin')
            ->get(route('admin.pengajuan.show', 2))
            ->assertForbidden();
    }

    public function test_all_admins_in_the_destination_unit_can_process_and_complete_a_ticket(): void
    {
        $adminA1 = $this->createAdmin('a1@example.com', 'admin_unit', 2);
        $adminA2 = $this->createAdmin('a2@example.com', 'admin_unit', 2);
        $this->createTestApplication(2, 'didisposisikan');

        $this->actingAs($adminA1, 'admin')
            ->get(route('admin.pengajuan.show', 1))
            ->assertOk();

        $this->assertDatabaseHas('pengajuan', [
            'id' => 1,
            'status' => 'diproses',
        ]);
        $this->assertDatabaseHas('riwayat_pengajuan', [
            'id_pengajuan' => 1,
            'status_baru' => 'diproses',
            'id_admin' => $adminA1->id,
        ]);

        $this->actingAs($adminA2, 'admin')
            ->get(route('admin.pengajuan.show', 1))
            ->assertOk();

        $this->assertSame(
            1,
            DB::table('riwayat_pengajuan')
                ->where('id_pengajuan', 1)
                ->where('status_baru', 'diproses')
                ->count()
        );

        $this->actingAs($adminA2, 'admin')
            ->post(route('admin.pengajuan.selesai', 1))
            ->assertRedirect(route('admin.pengajuan.show', 1));

        $this->assertDatabaseHas('pengajuan', [
            'id' => 1,
            'status' => 'selesai',
        ]);
        $this->assertDatabaseHas('riwayat_pengajuan', [
            'id_pengajuan' => 1,
            'status_baru' => 'selesai',
            'id_admin' => $adminA2->id,
        ]);
    }

    public function test_admin_ult_can_view_conversation_without_composer_while_admin_unit_can_reply(): void
    {
        $adminUlt = $this->createAdmin('ult@example.com', 'admin_ult', 1);
        $adminUnit = $this->createAdmin('unit@example.com', 'admin_unit', 2);
        $this->createTestApplication(2, 'diproses');

        Schema::create('pesan_pengajuan', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('id_pengajuan');
            $table->string('pengirim_tipe');
            $table->unsignedBigInteger('id_pengirim');
            $table->text('pesan');
            $table->string('lampiran')->nullable();
            $table->timestamp('dibuat_pada')->nullable();
        });

        DB::table('pesan_pengajuan')->insert([
            [
                'id_pengajuan' => 1,
                'pengirim_tipe' => 'pemohon',
                'id_pengirim' => 1,
                'pesan' => 'Pertanyaan pemohon',
                'dibuat_pada' => '2026-01-01 10:00:00',
            ],
            [
                'id_pengajuan' => 1,
                'pengirim_tipe' => 'admin',
                'id_pengirim' => $adminUnit->id,
                'pesan' => 'Jawaban dari unit',
                'dibuat_pada' => '2026-01-01 11:00:00',
            ],
        ]);

        $adminUltResponse = $this->actingAs($adminUlt, 'admin')
            ->get(route('admin.pengajuan.show', 1))
            ->assertOk()
            ->assertSee('Pertanyaan pemohon')
            ->assertSee('Jawaban dari unit')
            ->assertSee('Pemohon')
            ->assertSee('Petugas Unit')
            ->assertSee('class="detail-card detail-conversation-card detail-conversation-card--admin-ult"', false)
            ->assertDontSee('<form class="detail-chat-compose"', false)
            ->assertDontSee('<div class="detail-chat-compose detail-chat-compose--readonly"', false)
            ->assertDontSee('for="admin-chat-attachment"', false)
            ->assertDontSee('PDF, JPG, PNG, DOC, DOCX')
            ->assertDontSee('Kirim Pesan')
            ->assertDontSee('Mode baca saja untuk Admin ULT.');

        $this->actingAs($adminUnit, 'admin')
            ->get(route('admin.pengajuan.show', 1))
            ->assertOk()
            ->assertSee('<textarea id="admin-chat-message"', false)
            ->assertSee('for="admin-chat-attachment"', false)
            ->assertSee('PDF, JPG, PNG, DOC, DOCX')
            ->assertSee('Kirim Pesan');

        $this->assertDatabaseHas('pesan_pengajuan', [
            'id_pengajuan' => 1,
            'pesan' => 'Pertanyaan pemohon',
        ]);
        $this->assertDatabaseHas('pesan_pengajuan', [
            'id_pengajuan' => 1,
            'pesan' => 'Jawaban dari unit',
        ]);
        $this->assertStringContainsString('Pertanyaan pemohon', $adminUltResponse->getContent());
    }

    public function test_admin_from_another_unit_cannot_open_or_reject_a_ticket(): void
    {
        $adminUnitB = $this->createAdmin('b@example.com', 'admin_unit', 3);
        $this->createTestApplication(2, 'didisposisikan');

        $this->actingAs($adminUnitB, 'admin')
            ->get(route('admin.pengajuan.show', 1))
            ->assertForbidden();

        $this->actingAs($adminUnitB, 'admin')
            ->post(route('admin.pengajuan.tolak', 1), ['alasan' => 'Tidak sesuai unit.'])
            ->assertForbidden();

        $this->assertDatabaseHas('pengajuan', [
            'id' => 1,
            'status' => 'didisposisikan',
        ]);
    }

    public function test_sidebar_counts_and_keeps_the_pengajuan_menu_open_for_admin_roles(): void
    {
        $adminUlt = $this->createAdmin('ult@example.com', 'admin_ult', 1);
        $adminUnit = $this->createAdmin('unit@example.com', 'admin_unit', 2);

        $this->createTestApplication(2, 'baru', 1);
        $this->createTestApplication(3, 'diajukan', 2);
        $this->createTestApplication(2, 'diajukan', 3);
        $this->createTestApplication(2, 'didisposisikan', 4);
        $this->createTestApplication(3, 'didisposisikan', 5);
        $this->createTestApplication(2, 'diproses', 6);
        $this->createTestApplication(3, 'diproses', 7);
        $this->createTestApplication(2, 'diproses', 8);
        $this->createTestApplication(2, 'selesai', 9);

        $this->insertDisposition(3, $adminUlt->id, $adminUnit->id, 2);
        $this->insertDisposition(4, $adminUlt->id, $adminUnit->id, 2);
        $this->insertDisposition(5, $adminUlt->id, $this->createAdmin(
            'other-unit@example.com',
            'admin_unit',
            3
        )->id, 3);

        $adminUltResponse = $this->actingAs($adminUlt, 'admin')
            ->get(route('admin.pengajuan.index', ['tab' => 'diproses']));

        $adminUltResponse->assertOk()
            ->assertSee('class="nav-item menu-open"', false)
            ->assertSee('aria-expanded="true"', false)
            ->assertSee('text-bg-danger me-3">2</span>', false)
            ->assertSee('text-bg-danger me-3">3</span>', false);
        preg_match(
            '/<a href="[^"]*tab=selesai[^"]*"[^>]*>.*?<\/a>/s',
            $adminUltResponse->getContent(),
            $selesaiMenuLink
        );
        $this->assertNotEmpty($selesaiMenuLink);
        $this->assertStringNotContainsString('nav-badge', $selesaiMenuLink[0]);

        $adminUnitResponse = $this->actingAs($adminUnit, 'admin')
            ->get(route('admin.pengajuan.index', ['tab' => 'masuk']));

        $adminUnitResponse->assertOk()
            ->assertSee('class="nav-item menu-open"', false)
            ->assertSee('aria-expanded="true"', false)
            ->assertSee('text-bg-danger me-3">1</span>', false)
            ->assertSee('text-bg-danger me-3">2</span>', false);
    }

    public function test_unread_filter_counts_unique_conversations_only_for_relevant_units(): void
    {
        $adminUlt = $this->createAdmin('ult@example.com', 'admin_ult', 1);
        $adminUnit = $this->createAdmin('unit@example.com', 'admin_unit', 2);
        $otherUnitAdmin = $this->createAdmin('other-unit@example.com', 'admin_unit', 3);

        $this->createTestApplication(2, 'diproses', 1);
        $this->createTestApplication(2, 'diproses', 2);
        $this->createTestApplication(3, 'diproses', 3);

        Schema::create('pesan_pengajuan', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('id_pengajuan');
            $table->string('pengirim_tipe');
            $table->unsignedBigInteger('id_pengirim');
            $table->text('pesan');
            $table->string('lampiran')->nullable();
            $table->timestamp('dibuat_pada')->nullable();
        });

        Schema::create('pesan_pengajuan_baca', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('id_pengajuan');
            $table->unsignedBigInteger('id_admin');
            $table->unsignedBigInteger('dibaca_sampai_pesan_id')->nullable();
            $table->timestamp('dibaca_sampai')->nullable();
        });

        $firstMessageId = $this->insertIncomingMessage(1);
        $lastReadMessageId = $this->insertIncomingMessage(1);
        $this->insertIncomingMessage(2);
        $this->insertIncomingMessage(2);
        $this->insertIncomingMessage(3);

        DB::table('pesan_pengajuan_baca')->insert([
            'id_pengajuan' => 1,
            'id_admin' => $adminUnit->id,
            'dibaca_sampai_pesan_id' => $lastReadMessageId,
        ]);
        $this->insertDisposition(1, $adminUlt->id, $adminUnit->id, 2);
        $this->insertDisposition(2, $adminUlt->id, $adminUnit->id, 2);
        $this->insertDisposition(3, $adminUlt->id, $otherUnitAdmin->id, 3);

        $this->assertGreaterThan($firstMessageId, $lastReadMessageId);

        $adminUnitUnreadResponse = $this->actingAs($adminUnit, 'admin')
            ->get(route('admin.pengajuan.index', ['tab' => 'diproses', 'unread' => 1]))
            ->assertOk();

        $adminUnitUnreadResponse
            ->assertSee('Belum Dibaca')
            ->assertSee('class="pengajuan-message-filter__badge">1</span>', false)
            ->assertSee('ULT-2026-000002')
            ->assertDontSee('ULT-2026-000003');
        preg_match(
            '/<a class="pengajuan-message-filter[^"]*"[^>]*>.*?Semua Pesan.*?<\/a>/s',
            $adminUnitUnreadResponse->getContent(),
            $allMessagesFilter
        );
        $this->assertNotEmpty($allMessagesFilter);
        $this->assertStringNotContainsString('pengajuan-message-filter__badge', $allMessagesFilter[0]);

        $this->actingAs($adminUlt, 'admin')
            ->get(route('admin.pengajuan.index', ['tab' => 'diproses', 'unread' => 1]))
            ->assertOk()
            ->assertSee('class="pengajuan-message-filter__badge">2</span>', false);
    }

    public function test_destination_unit_admin_can_reject_without_a_reason_and_terminal_status_cannot_change(): void
    {
        $adminUnit = $this->createAdmin('unit@example.com', 'admin_unit', 2);
        $this->createTestApplication(2, 'diproses');

        $this->actingAs($adminUnit, 'admin')
            ->post(route('admin.pengajuan.tolak', 1))
            ->assertRedirect(route('admin.pengajuan.show', 1));

        $this->assertDatabaseHas('pengajuan', [
            'id' => 1,
            'status' => 'ditolak',
        ]);

        $this->actingAs($adminUnit, 'admin')
            ->post(route('admin.pengajuan.selesai', 1))
            ->assertStatus(409);

        $this->assertDatabaseHas('pengajuan', [
            'id' => 1,
            'status' => 'ditolak',
        ]);
    }

    public function test_admin_ult_cannot_complete_or_reject_a_ticket_directly(): void
    {
        $adminUlt = $this->createAdmin('ult@example.com', 'admin_ult', 1);
        $this->createTestApplication(2, 'diproses');

        $this->actingAs($adminUlt, 'admin')
            ->post(route('admin.pengajuan.tolak', 1))
            ->assertForbidden();

        $this->actingAs($adminUlt, 'admin')
            ->post(route('admin.pengajuan.selesai', 1))
            ->assertForbidden();

        $this->assertDatabaseHas('pengajuan', [
            'id' => 1,
            'status' => 'diproses',
        ]);
    }

    private function insertDisposition(
        int $applicationId,
        int $senderAdminId,
        int $targetAdminId,
        int $targetUnitId
    ): void {
        DB::table('disposisi_pengajuan')->insert([
            'id_pengajuan' => $applicationId,
            'id_unit_tujuan' => $targetUnitId,
            'id_admin_pengirim' => $senderAdminId,
            'id_admin_tujuan' => $targetAdminId,
            'status_disposisi' => 'dikirim',
        ]);
    }

    private function insertIncomingMessage(int $applicationId): int
    {
        return DB::table('pesan_pengajuan')->insertGetId([
            'id_pengajuan' => $applicationId,
            'pengirim_tipe' => 'pemohon',
            'id_pengirim' => 1,
            'pesan' => 'Pesan masuk',
        ]);
    }

    private function createAdmin(string $email, string $role, int $unitId): Admin
    {
        return Admin::query()->create([
            'nama_lengkap_gelar' => $email,
            'email' => $email,
            'kata_sandi' => 'secret',
            'nip' => $email,
            'peran' => $role,
            'id_unit' => $unitId,
        ]);
    }

    private function createTestApplication(int $unitId, string $status, int $id = 1): void
    {
        DB::table('unit')->insertOrIgnore([
            'id' => $unitId,
            'nama_unit' => 'Unit '.$unitId,
        ]);
        DB::table('layanan')->insert([
            'id' => $id,
            'id_unit' => $unitId,
            'nama_layanan' => 'Layanan '.$id,
        ]);
        DB::table('pengajuan')->insert([
            'id' => $id,
            'nomor_tiket' => sprintf('ULT-2026-%06d', $id),
            'id_pengguna' => 1,
            'id_layanan' => $id,
            'id_unit' => $unitId,
            'subjek' => 'Subjek '.$id,
            'deskripsi' => 'Deskripsi '.$id,
            'status' => $status,
        ]);
    }
}
