<?php

namespace Tests\Feature;

use Tests\TestCase;

class CocinaViewTest extends TestCase
{
    public function test_admin_cocina_view_renders_livewire_board(): void
    {
        $response = $this->get('/admin/cocina');

        $response->assertStatus(200)
            ->assertSee('Pantalla de Cocina')
            ->assertSee('wire:poll');
    }
}
