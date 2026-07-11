<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;


    public function test_admin_berhasil_login_dengan_kredensial_valid()
    {
        $user = User::factory()->create([
            'email' => 'admin@test.com',
            'role' => 'admin',
            'password' => bcrypt('password')
        ]);


        $response = $this->post('/login', [
            'email' => 'admin@test.com',
            'password' => 'password',
        ]);


        $response->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }



    public function test_admin_gagal_login_dengan_password_salah()
    {
        $user = User::factory()->create([
            'email' => 'admin@test.com',
            'role' => 'admin',
            'password' => bcrypt('password')
        ]);


        $response = $this->post('/login', [
            'email' => 'admin@test.com',
            'password' => 'salah',
        ]);


        $response->assertSessionHasErrors();

        $this->assertGuest();
    }



    public function test_admin_berhasil_logout()
    {
        $user = User::factory()->create([
            'role' => 'admin'
        ]);


        $response = $this
            ->actingAs($user)
            ->post('/logout');


        $response->assertRedirect('/');

        $this->assertGuest();
    }
}
