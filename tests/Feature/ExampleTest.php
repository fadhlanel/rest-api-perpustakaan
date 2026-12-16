<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_public_application_page_loads(): void
    {
        $this->get('https://ourlibrary.my.id/')
            ->assertOk()
            ->assertSee('Website masih dalam tahap pengembangan');
    }
}
