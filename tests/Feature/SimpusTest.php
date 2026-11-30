<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Doctor;
use App\Models\OperationalHour;
use App\Models\Poli;
use App\Models\QueueTicket;
use App\Models\Schedule;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SimpusTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $staff;

    private User $pasien;

    private Poli $poliUmum;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'staff']);
        Role::firstOrCreate(['name' => 'pasien']);

        $this->admin = User::factory()->create(['is_active' => true]);
        $this->admin->assignRole('admin');

        $this->staff = User::factory()->create(['is_active' => true]);
        $this->staff->assignRole('staff');

        $this->pasien = User::factory()->create(['is_active' => true]);
        $this->pasien->assignRole('pasien');

        SiteSetting::factory()->create();
        OperationalHour::factory()->create(['hari_ke' => now('Asia/Jakarta')->dayOfWeekIso, 'nama_hari' => 'Senin']);

        $this->poliUmum = Poli::factory()->create([
            'nama' => 'Poli Umum',
            'kode' => 'UMM',
            'kuota_per_hari' => 50,
            'is_active' => true,
        ]);
    }

    public function test_semua_halaman_publik_dapat_diakses_dengan_status_200(): void
    {
        $announcement = Announcement::factory()->create([
            'judul' => 'Program CKG Cimanggung',
            'slug' => 'program-ckg-cimanggung',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('UPTD Puskesmas Cimanggung')
            ->assertSee('Poli Umum');

        $this->get(route('jadwal'))->assertOk();
        $this->get(route('alur-layanan'))->assertOk();
        $this->get(route('antrean.index'))->assertOk();
        $this->get(route('pengumuman.index'))->assertOk();
        $this->get(route('pengumuman.show', $announcement->slug))->assertOk();
        $this->get(route('kontak'))->assertOk();
    }

    public function test_pendaftaran_antrean_online_memvalidasi_nik_dan_mencetak_tiket_pdf(): void
    {
        $this->post(route('antrean.store'), [
            'nik' => '123',
            'nama_pasien' => 'Asep',
            'jenis_kelamin' => 'L',
            'no_hp' => '08123456789',
            'poli_id' => $this->poliUmum->id,
            'tanggal_kunjungan' => now('Asia/Jakarta')->toDateString(),
            'jenis_pasien' => 'UMUM',
        ])->assertSessionHasErrors('nik');

        $response = $this->post(route('antrean.store'), [
            'nik' => '3211041205920001',
            'nama_pasien' => 'Asep Saepudin',
            'jenis_kelamin' => 'L',
            'no_hp' => '081234567890',
            'poli_id' => $this->poliUmum->id,
            'tanggal_kunjungan' => now('Asia/Jakarta')->toDateString(),
            'jenis_pasien' => 'BPJS',
            'no_bpjs' => '0001234567890',
            'keluhan' => 'Demam ringan',
        ]);

        $ticket = QueueTicket::firstOrFail();
        $this->assertSame('UMM-001', $ticket->nomor_antrean);
        $response->assertRedirect(route('antrean.tiket', $ticket));

        $this->get(route('antrean.tiket', $ticket))
            ->assertOk()
            ->assertSee('UMM-001')
            ->assertSee('Asep Saepudin');

        $pdf = $this->get(route('antrean.pdf', $ticket));
        $pdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdf->headers->get('content-type'));
    }

    public function test_middleware_spatie_role_membatasi_akses_sesuai_peran(): void
    {
        $this->actingAs($this->pasien)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($this->pasien)->get(route('admin.antrean.index'))->assertForbidden();

        $this->actingAs($this->staff)->get(route('admin.antrean.index'))->assertOk();
        $this->actingAs($this->staff)->get(route('admin.jadwal.index'))->assertOk();
        $this->actingAs($this->staff)->get(route('admin.poli.index'))->assertForbidden();
        $this->actingAs($this->staff)->get(route('admin.pengaturan.edit'))->assertForbidden();

        $this->actingAs($this->admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.poli.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.pengaturan.edit'))->assertOk();
    }

    public function test_admin_crud_dokter_jadwal_status_switcher_pengumuman_dan_antrean(): void
    {
        // 1. CRUD Poli
        $this->actingAs($this->admin)
            ->post(route('admin.poli.store'), [
                'kode' => 'GIG',
                'nama' => 'Poli Gigi',
                'deskripsi' => 'Layanan gigi',
                'ikon' => '🦷',
                'kuota_per_hari' => 30,
                'ruangan' => 'Ruang 02',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.poli.index'));

        $poliGigi = Poli::where('kode', 'GIG')->firstOrFail();

        // 2. CRUD Dokter
        $this->actingAs($this->admin)
            ->post(route('admin.dokter.store'), [
                'poli_id' => $poliGigi->id,
                'nama' => 'drg. Rina Kartika',
                'spesialisasi' => 'Dokter Gigi',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.dokter.index'));

        $doctor = Doctor::where('nama', 'drg. Rina Kartika')->firstOrFail();

        // 3. CRUD Jadwal + 1-Click Status Switcher
        $this->actingAs($this->staff)
            ->post(route('admin.jadwal.store'), [
                'doctor_id' => $doctor->id,
                'poli_id' => $poliGigi->id,
                'hari_ke' => 2,
                'jam_mulai' => '08:00',
                'jam_selesai' => '13:00',
                'status' => 'HADIR',
            ])
            ->assertRedirect(route('admin.jadwal.index'));

        $schedule = Schedule::firstOrFail();

        $this->actingAs($this->staff)
            ->patch(route('admin.jadwal.status', $schedule), ['status' => 'TUGAS_LUAR'])
            ->assertRedirect();

        $this->assertSame('TUGAS_LUAR', $schedule->fresh()->status);

        // 4. CRUD Pengumuman + Pin
        $this->actingAs($this->staff)
            ->post(route('admin.pengumuman.store'), [
                'judul' => 'Vaksinasi Gratis Cimanggung',
                'ringkasan' => 'Jadwal vaksinasi terbaru',
                'isi' => 'Dilaksanakan di aula Puskesmas.',
                'kategori' => 'VAKSINASI',
            ])
            ->assertRedirect(route('admin.pengumuman.index'));

        $ann = Announcement::where('judul', 'Vaksinasi Gratis Cimanggung')->firstOrFail();

        $this->actingAs($this->staff)
            ->patch(route('admin.pengumuman.pin', $ann))
            ->assertRedirect();

        $this->assertTrue($ann->fresh()->is_pinned);

        // 5. Status Antrean & Rekap PDF
        $ticket = QueueTicket::factory()->create(['poli_id' => $poliGigi->id, 'status' => 'MENUNGGU']);

        $this->actingAs($this->staff)
            ->patch(route('admin.antrean.status', $ticket), ['status' => 'DIPANGGIL'])
            ->assertRedirect();

        $this->assertSame('DIPANGGIL', $ticket->fresh()->status);
        $this->assertNotNull($ticket->fresh()->called_at);

        $this->actingAs($this->staff)
            ->patch(route('admin.antrean.status', $ticket), ['status' => 'SELESAI'])
            ->assertRedirect();

        $this->assertSame('SELESAI', $ticket->fresh()->status);
        $this->assertNotNull($ticket->fresh()->completed_at);

        $pdfRekap = $this->actingAs($this->staff)->get(route('admin.antrean.export-pdf'));
        $pdfRekap->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfRekap->headers->get('content-type'));

        // 6. Update Pengaturan Profil Puskesmas
        $this->actingAs($this->admin)
            ->put(route('admin.pengaturan.update'), [
                'nama' => 'UPTD Puskesmas Cimanggung',
                'dinas' => 'Dinkes Sumedang',
                'tagline' => 'Sehat Bersama',
                'alamat' => 'Jl. Raya Parakanmuncang',
                'telepon' => '(022) 7792-341',
                'telepon_darurat' => '0812-9587-4439',
                'whatsapp' => '6281295874439',
                'email' => 'puskesmascimanggung@gmail.com',
                'kepala_puskesmas' => 'dr. Hj. Heti Supriati, M.K.M.',
                'status_override' => 'FORCE_OPEN',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('site_settings', ['status_override' => 'FORCE_OPEN']);
    }
}
