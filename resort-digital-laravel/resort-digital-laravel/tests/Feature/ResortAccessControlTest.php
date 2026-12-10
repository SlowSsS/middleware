<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResortAccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_routes_are_accessible_to_guests(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Bienvenido al Resort Digital');
        $this->get('/login')->assertStatus(200)->assertSee('Iniciar Sesión');
        $this->get('/register')->assertStatus(200)->assertSee('Registro de Huésped');
    }

    public function test_guests_are_redirected_to_login_from_private_routes(): void
    {
        $this->get('/panel')->assertRedirect('/login');
        $this->get('/casino')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_minor_user_access_rules(): void
    {
        $minor = User::factory()->create([
            'is_admin' => false,
            'age' => 16,
        ]);

        $this->actingAs($minor)->get('/panel')
            ->assertStatus(200)
            ->assertSee('Habitación del Cliente');

        $this->actingAs($minor)->get('/casino')
            ->assertRedirect('/panel')
            ->assertSessionHas('error', 'Acceso denegado: Debes ser mayor de edad');

        $this->actingAs($minor)->get('/admin')
            ->assertStatus(403);
    }

    public function test_adult_regular_user_access_rules(): void
    {
        $adult = User::factory()->create([
            'is_admin' => false,
            'age' => 25,
        ]);

        $this->actingAs($adult)->get('/panel')->assertStatus(200);
        $this->actingAs($adult)->get('/casino')
            ->assertStatus(200)
            ->assertSee('Casino del Resort');
        $this->actingAs($adult)->get('/admin')->assertStatus(403);
    }

    public function test_adult_admin_user_can_access_all_zones(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
            'age' => 35,
        ]);

        $this->actingAs($admin)->get('/panel')->assertStatus(200);
        $this->actingAs($admin)->get('/casino')->assertStatus(200);
        $this->actingAs($admin)->get('/admin')
            ->assertStatus(200)
            ->assertSee('Oficina de Dirección');
    }

    public function test_user_seeder_creates_three_test_users(): void
    {
        $this->seed(UserSeeder::class);

        $this->assertDatabaseHas('users', [
            'email' => 'admin@resort.test',
            'is_admin' => true,
            'age' => 35,
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'adulto@resort.test',
            'is_admin' => false,
            'age' => 25,
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'menor@resort.test',
            'is_admin' => false,
            'age' => 16,
        ]);
    }
}
