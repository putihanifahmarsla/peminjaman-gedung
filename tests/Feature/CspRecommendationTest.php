<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Building;
use App\Models\Borrowing;
use App\Models\BuildingSchedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

class CspRecommendationTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function hc1_konflik_jadwal()
    {
        $building = Building::factory()
            ->meetingRoom()
            ->create([
                'capacity' => 100
            ]);

        $borrowing = Borrowing::factory()->create([
            'building_id' => $building->id
        ]);

        BuildingSchedule::create([
            'borrowing_id' => $borrowing->id,
            'building_id' => $building->id,
            'schedule_date' => now()->addDays(5)->format('Y-m-d'),
            'start_time' => '08:00:00',
            'end_time' => '10:00:00'
        ]);

        $response = $this->postJson(
            route('user.borrow.recommendation'),
            [
                'borrowing_type' => 'DOSEN',
                'event_type' => 'Seminar',
                'participant_count' => 50,
                'start_date' => now()->addDays(5)->format('Y-m-d'),
                'end_date' => now()->addDays(5)->format('Y-m-d'),
                'start_time' => '08:30',
                'end_time' => '09:30'
            ]
        );

        $response->assertStatus(422);
    }

    #[Test]
    public function hc2_batas_kapasitas_gedung()
    {
        Building::factory()
            ->meetingRoom()
            ->create([
                'capacity' => 20
            ]);

        $response = $this->postJson(
            route('user.borrow.recommendation'),
            [
                'borrowing_type' => 'DOSEN',
                'event_type' => 'Seminar',
                'participant_count' => 300,
                'start_date' => now()->addDays(5)->format('Y-m-d'),
                'end_date' => now()->addDays(5)->format('Y-m-d'),
                'start_time' => '08:00',
                'end_time' => '10:00'
            ]
        );

        $response->assertStatus(422);
    }

    #[Test]
    public function hc3_waktu_selesai_harus_lebih_besar_dari_waktu_mulai()
    {
        Building::factory()
            ->meetingRoom()
            ->create([
                'capacity' => 100
            ]);

        $response = $this->postJson(
            route('user.borrow.recommendation'),
            [
                'borrowing_type' => 'DOSEN',
                'event_type' => 'Seminar',
                'participant_count' => 50,
                'start_date' => now()->addDays(5)->format('Y-m-d'),
                'end_date' => now()->addDays(5)->format('Y-m-d'),
                'start_time' => '10:00',
                'end_time' => '08:00'
            ]
        );

        $response->assertStatus(422);
    }

    #[Test]
    public function hc4_durasi_peminjaman_minimal_satu_jam()
    {
        Building::factory()
            ->meetingRoom()
            ->create([
                'capacity' => 100
            ]);

        $response = $this->postJson(
            route('user.borrow.recommendation'),
            [
                'borrowing_type' => 'DOSEN',
                'event_type' => 'Seminar',
                'participant_count' => 50,
                'start_date' => now()->addDays(5)->format('Y-m-d'),
                'end_date' => now()->addDays(5)->format('Y-m-d'),
                'start_time' => '08:00',
                'end_time' => '08:30'
            ]
        );

        $response->assertStatus(422);
    }

    #[Test]
    public function hc5_peminjaman_harus_dalam_jam_operasional()
    {
        Building::factory()
            ->meetingRoom()
            ->create([
                'capacity' => 100
            ]);

        $response = $this->postJson(
            route('user.borrow.recommendation'),
            [
                'borrowing_type' => 'DOSEN',
                'event_type' => 'Seminar',
                'participant_count' => 50,
                'start_date' => now()->addDays(5)->format('Y-m-d'),
                'end_date' => now()->addDays(5)->format('Y-m-d'),
                'start_time' => '05:00',
                'end_time' => '08:00'
            ]
        );

        $response->assertStatus(422);
    }

    #[Test]
    public function hc6_mahasiswa_tidak_dapat_menggunakan_gedung_c()
    {
        Building::factory()
            ->meetingRoom()
            ->create([
                'building_name' => 'Gedung C',
                'capacity' => 300
            ]);

        $response = $this->postJson(
            route('user.borrow.recommendation'),
            [
                'borrowing_type' => 'MAHASISWA',
                'event_type' => 'Seminar',
                'participant_count' => 100,
                'start_date' => now()->addDays(5)->format('Y-m-d'),
                'end_date' => now()->addDays(5)->format('Y-m-d'),
                'start_time' => '08:00',
                'end_time' => '10:00'
            ]
        );

        $response->assertStatus(422);
    }

    #[Test]
    public function hc7_pengajuan_minimal_h_minus_tiga()
    {
        $response = $this->postJson(
            route('user.borrow.recommendation'),
            [
                'borrowing_type' => 'DOSEN',
                'event_type' => 'Seminar',
                'participant_count' => 50,
                'start_date' => now()->addDay()->format('Y-m-d'),
                'end_date' => now()->addDay()->format('Y-m-d'),
                'start_time' => '08:00',
                'end_time' => '10:00'
            ]
        );

        $response->assertStatus(422);
    }

    #[Test]
    public function hc8_ruang_kelas_hanya_dapat_digunakan_pada_akhir_pekan()
    {
        Building::factory()
            ->classroom()
            ->create([
                'capacity' => 100
            ]);

        $response = $this->postJson(
            route('user.borrow.recommendation'),
            [
                'borrowing_type' => 'MAHASISWA',
                'event_type' => 'Seminar',
                'participant_count' => 30,
                'start_date' => now()->next('Monday')->format('Y-m-d'),
                'end_date' => now()->next('Monday')->format('Y-m-d'),
                'start_time' => '08:00',
                'end_time' => '10:00'
            ]
        );

        $response->assertStatus(422);
    }

    #[Test]
    public function hc9_peminjam_umum_hanya_dapat_menggunakan_gedung_pkm_dan_teater()
    {
        Building::factory()
            ->meetingRoom()
            ->create([
                'building_name' => 'Gedung A',
                'capacity' => 300
            ]);

        $response = $this->postJson(
            route('user.borrow.recommendation'),
            [
                'borrowing_type' => 'UMUM',
                'event_type' => 'Seminar',
                'participant_count' => 100,
                'start_date' => now()->addDays(5)->format('Y-m-d'),
                'end_date' => now()->addDays(5)->format('Y-m-d'),
                'start_time' => '08:00',
                'end_time' => '10:00'
            ]
        );

        $response->assertStatus(422);
    }

    #[Test]
    public function hc10_gedung_pkm_hanya_untuk_mahasiswa_dengan_minimal_tiga_ratus_peserta()
    {
        Building::factory()
            ->meetingRoom()
            ->create([
                'building_name' => 'Gedung PKM',
                'capacity' => 500
            ]);

        $response = $this->postJson(
            route('user.borrow.recommendation'),
            [
                'borrowing_type' => 'MAHASISWA',
                'event_type' => 'Seminar',
                'participant_count' => 100,
                'start_date' => now()->addDays(5)->format('Y-m-d'),
                'end_date' => now()->addDays(5)->format('Y-m-d'),
                'start_time' => '08:00',
                'end_time' => '10:00'
            ]
        );

        $response->assertStatus(422);
    }
}
