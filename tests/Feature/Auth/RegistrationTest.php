<?php

namespace Tests\Feature\Auth;

use App\Livewire\Auth\Register;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        \Spatie\Permission\Models\Role::create(['name' => 'student']);

        \App\Models\Grade::factory()->create(['id' => 1, 'name' => 'طالب جامعي']);

        Livewire::test(Register::class)
            ->set('first_name', 'Test')
            ->set('last_name', 'User')
            ->set('phone', '01000000000')
            ->set('parent_phone', '01111111111')
            ->set('governorate', 'القاهرة')
            ->set('grade_id', 1)
            ->set('stream', '')
            ->set('email', 'test@example.com')
            ->set('password', 'password')
            ->set('password_confirmation', 'password')
            ->call('register')
            ->assertRedirect(route('home'));

        $this->assertAuthenticated();
    }
}