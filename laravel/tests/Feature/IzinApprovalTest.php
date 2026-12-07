<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Keperluan;
use App\Models\Kunjungan;
use App\Models\Tamu;
use App\Models\User;
use App\Models\ZonaAkses;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class IzinApprovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_approval_accepts_duration_from_posted_form_as_minutes(): void
    {
        Notification::fake();
        $this->travelTo(Carbon::parse('2026-12-07 20:00:00'));

        $guruPiket = User::create([
            'nama' => 'Guru Piket',
            'username' => 'gurupiket',
            'password' => 'password',
            'role' => Role::GURU_PIKET,
            'no_hp' => '081200000001',
        ]);
        $tamu = Tamu::create([
            'nik' => '1234567890123456',
            'nama' => 'Tamu Uji',
            'no_hp' => '081200000002',
            'instansi' => 'Uji',
        ]);
        $keperluan = Keperluan::create(['nama_keperluan' => 'Keperluan Uji']);
        $kunjungan = Kunjungan::create([
            'id_tamu' => $tamu->id_tamu,
            'id_keperluan' => $keperluan->id_keperluan,
            'tujuan_temui' => 'Uji',
            'no_kunjungan' => 'UJI-20261207-0001',
            'jenis' => 'walk_in',
            'status' => 'menunggu_izin',
            'tanggal_kunjungan' => '2026-12-07',
            'waktu_daftar' => now(),
        ]);
        $zona = ZonaAkses::create(['nama_zona' => 'Zona Uji']);

        $this->actingAs($guruPiket)
            ->post(route('guru-piket.izin.setujui', $kunjungan), [
                'id_zona' => $zona->id_zona,
                'durasi' => '60',
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Izin disetujui');

        $this->assertDatabaseHas('izin_akses', [
            'id_kunjungan' => $kunjungan->id_kunjungan,
            'berlaku_sampai' => '2026-12-07 21:00:00',
        ]);
        $this->assertDatabaseHas('kunjungan', [
            'id_kunjungan' => $kunjungan->id_kunjungan,
            'status' => 'disetujui',
        ]);
    }
}
