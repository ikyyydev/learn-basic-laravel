<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class URLGenerationTest extends TestCase
{
    public function testURLGeneration() {
        $this->get('/url/current?name=rifki')->assertSeeText('/url/current?name=rifki');
    }
}
