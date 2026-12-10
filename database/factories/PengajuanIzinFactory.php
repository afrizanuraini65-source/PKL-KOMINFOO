<?php

namespace Database\Factories;

use App\JenisIzin;
use App\Models\PengajuanIzin;
use App\Models\User;
use App\StatusPengajuan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PengajuanIzin>
 */
class PengajuanIzinFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'tanggal' => today()->addDay()->toDateString(),
            'jenis' => JenisIzin::Izin,
            'alasan' => fake()->sentence(3),
            'keterangan' => null,
            'status' => StatusPengajuan::Menunggu,
        ];
    }

    public function sakit(): static
    {
        return $this->state(fn (): array => ['jenis' => JenisIzin::Sakit]);
    }
}
