<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;
use Tests\TestCase;

class ApplicationFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_submit_application()
    {
        Volt::test('frontend.home.application')
            ->call('selectService', 'repair')
            ->assertSet('step', 2)
            ->set('damageDetail', 'Kol kopuk')
            ->call('nextStep')
            ->assertSet('step', 3)
            ->set('appointmentDate', '2026-10-10')
            ->set('appointmentTime', '10:00')
            ->call('nextStep')
            ->assertSet('step', 4)
            ->set('name', 'Ali')
            ->set('surname', 'Veli')
            ->set('phone', '1234567890')
            ->set('email', 'ali@veli.com')
            ->call('submit')
            ->assertSet('isSubmitted', true);

        $this->assertDatabaseHas('applications', [
            'name' => 'Ali',
            'email' => 'ali@veli.com',
        ]);
    }
}
