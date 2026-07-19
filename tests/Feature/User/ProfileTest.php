<?php

namespace Tests\Feature\User;

use App\Models\User;
use App\Livewire\Profile\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(Settings::class)
            ->set('name', 'Test User Updated')
            ->set('timezone', 'America/New_York')
            ->call('updateProfile');

        $user->refresh();

        $this->assertSame('Test User Updated', $user->name);
        $this->assertSame('America/New_York', $user->timezone);
    }
}