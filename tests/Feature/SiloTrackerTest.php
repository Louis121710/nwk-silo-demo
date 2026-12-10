<?php

namespace Tests\Feature;

use App\Models\Silo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiloTrackerTest extends TestCase
{
    use RefreshDatabase;

    public function test_silo_requires_a_name(): void
    {
        $response = $this->post('/silos', [
            'name' => '',
            'capacity' => 100,
        ]);

        $response->assertSessionHasErrors('name');
        $this->assertDatabaseCount('silos', 0);
    }

    public function test_silo_can_be_created(): void
    {
        $response = $this->post('/silos', [
            'name' => 'Silo A',
            'capacity' => 100,
        ]);

        $response->assertRedirect(route('silos.index'));
        $this->assertDatabaseHas('silos', [
            'name' => 'Silo A',
            'capacity' => 100,
        ]);
    }

    public function test_delivery_is_recorded_when_it_fits(): void
    {
        $silo = Silo::create(['name' => 'Silo A', 'capacity' => 100]);

        $response = $this->post(route('silos.deliveries.store', $silo), [
            'farmer_name' => 'Botha',
            'tonnes' => 60,
            'delivered_on' => now()->toDateString(),
        ]);

        $response->assertRedirect(route('silos.show', $silo));
        $this->assertDatabaseHas('deliveries', [
            'silo_id' => $silo->id,
            'farmer_name' => 'Botha',
        ]);
    }

    public function test_delivery_is_refused_when_the_silo_is_too_full(): void
    {
        $silo = Silo::create(['name' => 'Silo A', 'capacity' => 100]);
        $silo->deliveries()->create([
            'farmer_name' => 'Botha',
            'tonnes' => 80,
            'delivered_on' => now()->toDateString(),
        ]);

        $response = $this->post(route('silos.deliveries.store', $silo), [
            'farmer_name' => 'Van Wyk',
            'tonnes' => 30, // only 20 free
            'delivered_on' => now()->toDateString(),
        ]);

        $response->assertSessionHasErrors('tonnes');
        $this->assertDatabaseCount('deliveries', 1); // the refused one was not saved
    }
}
