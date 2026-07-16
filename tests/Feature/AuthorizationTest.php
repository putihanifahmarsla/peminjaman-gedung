<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function guest_tidak_dapat_mengakses_dashboard_admin()
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect('/login');
    }

    #[Test]
    public function guest_tidak_dapat_mengakses_halaman_fasilitas()
    {
        $response = $this->get(route('admin.facilities.index'));

        $response->assertRedirect('/login');
    }

    #[Test]
    public function guest_tidak_dapat_mengakses_halaman_gedung()
    {
        $response = $this->get(route('admin.buildings.index'));

        $response->assertRedirect('/login');
    }

    #[Test]
    public function guest_tidak_dapat_mengakses_halaman_peminjaman()
    {
        $response = $this->get(route('admin.borrowings.index'));

        $response->assertRedirect('/login');
    }

    #[Test]
    public function guest_tidak_dapat_mengakses_halaman_laporan()
    {
        $response = $this->get(route('admin.reports.index'));

        $response->assertRedirect('/login');
    }

    #[Test]
    public function guest_tidak_dapat_mengakses_manajemen_email()
    {
        $response = $this->get(route('admin.blocked-emails.index'));

        $response->assertRedirect('/login');
    }
}
