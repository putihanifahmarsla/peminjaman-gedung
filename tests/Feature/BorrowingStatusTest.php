<?php

namespace Tests\Feature;

use App\Models\Borrowing;
use App\Models\Building;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class BorrowingStatusTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function pengguna_dapat_melihat_status_peminjaman()
    {
        $building = Building::factory()->create();

        $borrowing = Borrowing::factory()->create([
            'building_id' => $building->id,
            'borrowing_code' => 'PMJ-2026-000001',
            'status' => 'approved',
        ]);

        $response = $this->postJson(
            route('user.borrow.status.search'),
            [
                'keyword' => 'PMJ-2026-000001'
            ]
        );

        $response->assertStatus(200);

        $response->assertJson([
            'success' => true
        ]);

        $response->assertJsonStructure([
            'success',
            'data' => [
                'code',
                'event_type',
                'location',
                'room',
                'date_time',
                'participant_count',
                'submit_date',
                'borrower_type',
                'borrower_name',
                'email',
                'status',
                'information'
            ]
        ]);
    }

    #[Test]
    public function kode_peminjaman_yang_tidak_ada_akan_ditolak()
    {
        $response = $this->postJson(
            route('user.borrow.status.search'),
            [
                'keyword' => 'PMJ-999999'
            ]
        );

        $response->assertStatus(200);

        $response->assertJson([
            'success' => false
        ]);
    }

    #[Test]
    public function kode_peminjaman_tidak_boleh_kosong()
    {
        $response = $this->postJson(
            route('user.borrow.status.search'),
            [
                'keyword' => ''
            ]
        );

        $response->assertStatus(200);

        $response->assertJson([
            'success' => false
        ]);
    }
}
