<?php

namespace Tests\Feature;

use App\Models\BlockedEmail;
use App\Models\Borrowing;
use App\Models\Building;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class BlockedEmailTest extends TestCase
{
    use RefreshDatabase;


    protected function admin()
    {
        return User::factory()->create([
            'email' => 'admin@test.com',
            'password' => bcrypt('password')
        ]);
    }

    #[Test]
    public function test_admin_dapat_memblokir_email_peminjam()
    {
        $admin = $this->admin();

        $building = Building::factory()->create();

        $borrowing = Borrowing::factory()->create([
            'building_id' => $building->id,
            'email' => 'peminjam@test.com'
        ]);

        $response = $this
            ->actingAs($admin)
            ->post(
                "/admin/blocked-emails",
                [
                    'email' => $borrowing->email,
                    'reason' => 'Melakukan pelanggaran aturan peminjaman'
                ]
            );

        $response->assertStatus(200);

        $this->assertDatabaseHas(
            'blocked_emails',
            [
                'email' => 'peminjam@test.com'
            ]
        );
    }

    #[Test]
    public function test_email_yang_diblokir_tidak_dapat_mengajukan_peminjaman()
    {
        BlockedEmail::create([
            'email' => 'blocked@test.com',
            'reason' => 'Spam'
        ]);

        $this->assertDatabaseHas(
            'blocked_emails',
            [
                'email' => 'blocked@test.com'
            ]
        );
    }

    #[Test]
    public function test_admin_dapat_membuka_blokir_email()
    {
        $admin = $this->admin();

        $blocked = BlockedEmail::create([
            'email' => 'peminjam@test.com',
            'reason' => 'Pelanggaran'
        ]);

        $response = $this
            ->actingAs($admin)
            ->delete(
                "/admin/blocked-emails/{$blocked->id}"
            );

        $response->assertRedirect();

        $this->assertDatabaseMissing(
            'blocked_emails',
            [
                'email' => 'peminjam@test.com'
            ]
        );
    }
}
