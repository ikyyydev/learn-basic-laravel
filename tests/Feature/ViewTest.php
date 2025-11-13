<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ViewTest extends TestCase
{
    public function testView() {
        $this->get('/hello')
            ->assertSeeText("Hello Rifki Jaya Afandi");
    }

    public function testNested() {
        $this->get('/hello/world')
            ->assertSeeText("World Rifki Jaya Afandi");
    }

    public function testTemplate() {
        $this->view('hello', ['name' => 'Rifki Jaya Afandi'])
            ->assertSeeText('Hello Rifki Jaya Afandi');

            $this->view('hello.world', ['name' => 'Rifki Jaya Afandi'])
            ->assertSeeText('World Rifki Jaya Afandi');
    }
}
