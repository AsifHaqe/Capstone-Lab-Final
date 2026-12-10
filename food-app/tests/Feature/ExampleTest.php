<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_bakery_menu_and_order_snapshot_are_available(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('Pastries')
            ->assertSee('Pizza')
            ->assertSee('Burgers')
            ->assertSee('Drinks')
            ->assertSee('Save order snapshot')
            ->assertSee('৳');
    }
}
