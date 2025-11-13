<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SessionControllerTest extends TestCase
{
    public function testCreateSession() {
        $this->get('/session/create')->assertSeeText('OK')->assertSessionHas('name', 'Rifki')->assertSessionHas('isMember', 'true');
    }

    public function testGetSession() {
        $this->withSession([
            'name' => 'Rifki',
            'isMember' => true
        ])->get('/session/get')->assertSeeText('User Id: Rifki, Is Member: true');
    }
}
