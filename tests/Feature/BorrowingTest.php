<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\User;
use App\Services\CSP\CspService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Mockery;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;


class BorrowingTest extends TestCase
{
    use RefreshDatabase;

    protected function mockCsp(Building $building)
    {
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' =>
            Http::response([
                'success' => true,
            ], 200),
        ]);

        $mock = Mockery::mock(CspService::class);

        $mock->shouldReceive('isPreRequisiteValid')
            ->andReturn(true);

        $mock->shouldReceive('getRecommendations')
            ->zeroOrMoreTimes()
            ->andReturn(
                collect([
                    $building
                ])
            );

        $this->app->instance(
            CspService::class,
            $mock
        );
    }

    #[Test]
    public function test_user_berhasil_mengajukan_peminjaman()
    {

        $building = Building::factory()->create([
            'status' => 'active',
            'capacity' => 500
        ]);

        $this->mockCsp($building);

        $response = $this
            ->withHeaders([
                'Accept' => 'application/json'
            ])
            ->post('/user/borrow/store', [

                'building_id' => $building->id,
                'borrowing_name' => 'Seminar Teknologi',
                'borrowing_type' => 'Internal',
                'phone_number' => '08123456789',
                'identity_number' => '123456789',
                'email' => 'user@test.com',
                'institution' => 'Kampus',
                'event_type' => 'Seminar',
                'participant_count' => 100,
                'start_date' => now()
                    ->addDays(5)
                    ->format('Y-m-d'),

                'end_date' => now()
                    ->addDays(5)
                    ->format('Y-m-d'),

                'start_time' => '08:00',

                'end_time' => '12:00',

                'document' => UploadedFile::fake()
                    ->create(
                        'proposal.pdf',
                        100,
                        'application/pdf'
                    ),

                'g-recaptcha-response' => 'testing-token',

            ]);

        $response->dump();
        $response->assertStatus(200);

        $response->assertJson([

            'success' => true

        ]);

        $this->assertDatabaseHas('borrowings', [
            'borrowing_name' => 'Seminar Teknologi',
            'status' => 'pending'
        ]);
    }

    #[Test]
    public function test_pengajuan_gagal_jika_tanpa_dokumen()
    {

        $building = Building::factory()->create([
            'status' => 'active',
            'capacity' => 500
        ]);

        $this->mockCsp($building);

        $response = $this
            ->withHeaders([
                'Accept' => 'application/json'
            ])
            ->post('/user/borrow/store', [
                'building_id' => $building->id,
                'borrowing_name' => 'Test',
                'borrowing_type' => 'Internal',
                'phone_number' => '081111111',
                'identity_number' => '12345',
                'email' => 'test@test.com',
                'event_type' => 'Seminar',
                'participant_count' => 100,
                'start_date' => now()
                    ->addDays(5)
                    ->format('Y-m-d'),

                'end_date' => now()
                    ->addDays(5)
                    ->format('Y-m-d'),

                'start_time' => '08:00',

                'end_time' => '12:00',

                'g-recaptcha-response' => 'testing-token'

            ]);

        $response->assertStatus(422);
    }

    #[Test]
    public function test_pengajuan_gagal_jika_jam_kurang_dari_satu_jam()
    {

        $building = Building::factory()->create([
            'status' => 'active',
            'capacity' => 500
        ]);

        $this->mockCsp($building);

        $response = $this
            ->post('/user/borrow/store', [
                'building_id' => $building->id,
                'borrowing_name' => 'Test',
                'borrowing_type' => 'Internal',
                'phone_number' => '08111111',
                'identity_number' => '123',
                'email' => 'test2@test.com',
                'event_type' => 'Seminar',
                'participant_count' => 50,
                'start_date' => now()
                    ->addDays(5)
                    ->format('Y-m-d'),

                'end_date' => now()
                    ->addDays(5)
                    ->format('Y-m-d'),

                'start_time' => '08:00',
                'end_time' => '08:30',
                'document' => UploadedFile::fake()
                    ->create(
                        'proposal.pdf',
                        100,
                        'application/pdf'
                    ),

                'g-recaptcha-response' => 'testing-token'

            ]);

        $response->assertStatus(422);
    }
}
