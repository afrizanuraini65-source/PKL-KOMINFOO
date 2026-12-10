<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\Presence;
use App\Models\Setting;
use App\Models\User;
use App\StatusPresensi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PresensiTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_member_can_check_in_on_time_and_check_out_once(): void
    {
        Setting::simpan(['jam_masuk' => '07:30', 'toleransi_terlambat' => 0]);
        Carbon::setTestNow(Carbon::create(2026, 12, 10, 7, 15, 0, 'Asia/Jakarta'));

        $anggota = User::factory()->create();

        $this->actingAs($anggota)->post(route('presensi.check-out'))->assertSessionHas('error');

        $this->actingAs($anggota)->post(route('presensi.check-in'))->assertSessionHas('success');

        $presensi = Presence::where('user_id', $anggota->id)->firstOrFail();
        $this->assertSame(StatusPresensi::Hadir, $presensi->status);
        $this->assertSame('07:15', $presensi->jamMasukSingkat());

        // Cegah presensi ganda
        $this->actingAs($anggota)->post(route('presensi.check-in'))->assertSessionHas('error');
        $this->assertSame(1, Presence::where('user_id', $anggota->id)->count());

        // Check-out
        Carbon::setTestNow(Carbon::create(2026, 12, 10, 16, 0, 0, 'Asia/Jakarta'));
        $this->actingAs($anggota)->post(route('presensi.check-out'))->assertSessionHas('success');
        $this->assertSame('16:00', $presensi->fresh()->jamPulangSingkat());

        // Check-out kedua ditolak
        $this->actingAs($anggota)->post(route('presensi.check-out'))->assertSessionHas('error');
    }

    public function test_check_in_after_configured_jam_masuk_is_terlambat(): void
    {
        $anggota = User::factory()->create();

        $this->actingAs($anggota)->put(route('presensi.pengaturan'), [
            'jam_masuk' => '07:30',
            'jam_pulang' => '16:00',
            'toleransi_terlambat' => 10,
        ])->assertSessionHas('success');

        Carbon::setTestNow(Carbon::create(2026, 12, 10, 7, 45, 0, 'Asia/Jakarta'));

        $this->actingAs($anggota)->post(route('presensi.check-in'))->assertSessionHas('success');

        $this->assertDatabaseHas('presences', [
            'user_id' => $anggota->id,
            'status' => StatusPresensi::Terlambat->value,
        ]);
    }

    public function test_member_can_record_izin_and_only_edit_own_presence(): void
    {
        $anggotaA = User::factory()->create(['name' => 'Ahmad']);
        $anggotaB = User::factory()->create(['name' => 'Mikail']);

        $this->actingAs($anggotaA)->post(route('presensi.status'), [
            'tanggal' => today()->toDateString(),
            'status' => 'Sakit',
            'keterangan' => 'Demam dan istirahat',
        ])->assertRedirect(route('presensi.index'));

        $presensiA = Presence::where('user_id', $anggotaA->id)->firstOrFail();

        // Anggota lain bisa melihat tetapi tidak bisa mengedit
        $this->actingAs($anggotaB)->get(route('presensi.index'))
            ->assertOk()
            ->assertSee('Ahmad')
            ->assertSee('Demam dan istirahat');

        $this->actingAs($anggotaB)->get(route('presensi.edit', $presensiA))->assertForbidden();
        $this->actingAs($anggotaB)->put(route('presensi.update', $presensiA), [
            'status' => 'Izin',
            'keterangan' => 'Diubah orang lain',
        ])->assertForbidden();

        // Pemilik bisa mengedit miliknya sendiri
        $this->actingAs($anggotaA)->put(route('presensi.update', $presensiA), [
            'status' => 'Izin',
            'keterangan' => 'Keperluan keluarga',
        ])->assertRedirect(route('presensi.index'));

        $this->assertDatabaseHas('presences', [
            'id' => $presensiA->id,
            'status' => 'Izin',
            'keterangan' => 'Keperluan keluarga',
        ]);
    }

    public function test_presensi_index_filters_by_bidang_and_member(): void
    {
        $daftarBidang = Bidang::daftarResmi();
        $aptika = $daftarBidang->firstWhere('nama_bidang', 'Bidang Aplikasi Informatika');
        $sekretariat = $daftarBidang->firstWhere('nama_bidang', 'Sekretariat');

        $anggotaA = User::factory()->create(['name' => 'Afriza', 'bidang_id' => $aptika->id]);
        $anggotaB = User::factory()->create(['name' => 'Kiara', 'bidang_id' => $sekretariat->id]);

        Presence::factory()->for($anggotaA)->create(['keterangan' => 'Hadir Aptika']);
        Presence::factory()->for($anggotaB)->create(['keterangan' => 'Hadir Sekretariat']);

        $this->actingAs($anggotaA)
            ->get(route('presensi.index', ['bidang_id' => $sekretariat->id]))
            ->assertOk()
            ->assertSee('Hadir Sekretariat')
            ->assertDontSee('Hadir Aptika');
    }

    public function test_presensi_index_filters_by_pkl_periode(): void
    {
        $anggota = User::factory()->create();

        Presence::factory()->for($anggota)->create(['tanggal' => '2026-12-10', 'keterangan' => 'Presensi Des 2026']);
        Presence::factory()->for($anggota)->create(['tanggal' => '2025-12-10', 'keterangan' => 'Presensi Des 2025']);
        Presence::factory()->for($anggota)->create(['tanggal' => '2027-03-05', 'keterangan' => 'Presensi Mar 2027']);

        $this->actingAs($anggota)
            ->get(route('presensi.index', ['periode' => '2026-12']))
            ->assertOk()
            ->assertSee('Presensi Des 2026')
            ->assertDontSee('Presensi Des 2025')
            ->assertDontSee('Presensi Mar 2027');
    }
}
