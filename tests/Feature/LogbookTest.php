<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\Logbook;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogbookTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_members_can_view_all_logbooks_but_only_owner_can_modify(): void
    {
        $anggotaA = User::factory()->create(['name' => 'Afriza']);
        $anggotaB = User::factory()->create(['name' => 'Galang']);

        $milikA = Logbook::factory()->for($anggotaA)->create(['judul_kegiatan' => 'Tugas Afriza']);
        $milikB = Logbook::factory()->for($anggotaB)->create(['judul_kegiatan' => 'Tugas Galang']);

        // Transparan: Afriza dapat melihat logbook Galang
        $this->actingAs($anggotaA)
            ->get(route('logbooks.index'))
            ->assertOk()
            ->assertSee('Tugas Afriza')
            ->assertSee('Tugas Galang');

        // Backend menolak edit & hapus milik anggota lain
        $this->actingAs($anggotaA)->get(route('logbooks.edit', $milikB))->assertForbidden();
        $this->actingAs($anggotaA)->put(route('logbooks.update', $milikB), [
            'tanggal' => today()->toDateString(),
            'bidang_id' => $milikB->bidang_id,
            'judul_kegiatan' => 'Diubah ilegal',
            'deskripsi_kegiatan' => 'Tidak boleh',
            'status' => 'Selesai',
        ])->assertForbidden();
        $this->actingAs($anggotaA)->delete(route('logbooks.destroy', $milikB))->assertForbidden();

        // Pemilik bisa edit miliknya sendiri
        $this->actingAs($anggotaA)->get(route('logbooks.edit', $milikA))->assertOk();
    }

    public function test_store_uses_selected_bidang_and_ignores_spoofed_user_id(): void
    {
        $anggota = User::factory()->create();
        $anggotaLain = User::factory()->create();
        $ikp = Bidang::daftarResmi()->firstWhere('nama_bidang', 'Bidang Informasi dan Komunikasi Publik');

        $this->actingAs($anggota)->post(route('logbooks.store'), [
            'user_id' => $anggotaLain->id,
            'tanggal' => today()->toDateString(),
            'bidang_id' => $ikp->id,
            'judul_kegiatan' => 'Liputan kegiatan dinas',
            'deskripsi_kegiatan' => 'Dokumentasi dan publikasi berita.',
            'status' => 'Selesai',
        ])->assertRedirect(route('logbooks.index'))->assertSessionHas('success');

        $this->assertDatabaseHas('logbooks', [
            'user_id' => $anggota->id,
            'bidang_id' => $ikp->id,
            'judul_kegiatan' => 'Liputan kegiatan dinas',
        ]);
    }

    public function test_index_filters_by_bidang_member_and_keyword(): void
    {
        $daftarBidang = Bidang::daftarResmi();
        $aptika = $daftarBidang->firstWhere('nama_bidang', 'Bidang Aplikasi Informatika');
        $sekretariat = $daftarBidang->firstWhere('nama_bidang', 'Sekretariat');

        $anggotaA = User::factory()->create();
        $anggotaB = User::factory()->create();

        Logbook::factory()->for($anggotaA)->create([
            'bidang_id' => $aptika->id,
            'judul_kegiatan' => 'Build API',
        ]);
        Logbook::factory()->for($anggotaB)->create([
            'bidang_id' => $sekretariat->id,
            'judul_kegiatan' => 'Surat masuk',
        ]);

        $this->actingAs($anggotaA)
            ->get(route('logbooks.index', ['bidang_id' => $sekretariat->id]))
            ->assertOk()
            ->assertSee('Surat masuk')
            ->assertDontSee('Build API');

        $this->actingAs($anggotaA)
            ->get(route('logbooks.index', ['search' => 'Build']))
            ->assertOk()
            ->assertSee('Build API')
            ->assertDontSee('Surat masuk');
    }

    public function test_owner_can_update_and_delete_own_logbook(): void
    {
        $anggota = User::factory()->create();
        $logbook = Logbook::factory()->for($anggota)->proses()->create();
        $sekretariat = Bidang::daftarResmi()->firstWhere('nama_bidang', 'Sekretariat');

        $this->actingAs($anggota)->put(route('logbooks.update', $logbook), [
            'tanggal' => today()->toDateString(),
            'bidang_id' => $sekretariat->id,
            'judul_kegiatan' => 'Judul diperbarui',
            'deskripsi_kegiatan' => 'Deskripsi diperbarui',
            'status' => 'Selesai',
        ])->assertRedirect(route('logbooks.index'));

        $this->assertDatabaseHas('logbooks', [
            'id' => $logbook->id,
            'bidang_id' => $sekretariat->id,
            'judul_kegiatan' => 'Judul diperbarui',
            'status' => 'Selesai',
        ]);

        $this->actingAs($anggota)->delete(route('logbooks.destroy', $logbook))
            ->assertRedirect(route('logbooks.index'));

        $this->assertModelMissing($logbook);
    }

    public function test_index_filters_by_pkl_periode_without_mixing_years(): void
    {
        $anggota = User::factory()->create();

        Logbook::factory()->for($anggota)->create(['tanggal' => '2026-12-10', 'judul_kegiatan' => 'Kegiatan Des 2026']);
        Logbook::factory()->for($anggota)->create(['tanggal' => '2025-12-10', 'judul_kegiatan' => 'Kegiatan Des 2025']);
        Logbook::factory()->for($anggota)->create(['tanggal' => '2027-01-15', 'judul_kegiatan' => 'Kegiatan Jan 2027']);

        // Semua Periode menampilkan seluruh data
        $this->actingAs($anggota)->get(route('logbooks.index'))
            ->assertOk()
            ->assertSee('Kegiatan Des 2026')
            ->assertSee('Kegiatan Des 2025')
            ->assertSee('Kegiatan Jan 2027');

        // Desember 2026 tidak tertukar dengan Desember 2025 atau Januari 2027
        $this->actingAs($anggota)->get(route('logbooks.index', ['periode' => '2026-12']))
            ->assertOk()
            ->assertSee('Kegiatan Des 2026')
            ->assertDontSee('Kegiatan Des 2025')
            ->assertDontSee('Kegiatan Jan 2027');

        // Periode di luar masa PKL ditolak
        $this->actingAs($anggota)->get(route('logbooks.index', ['periode' => '2026-05']))
            ->assertSessionHasErrors('periode');
    }
}
