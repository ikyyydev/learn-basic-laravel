<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CookieControllerTest extends TestCase
{
   public function testCreateCookie() {
        $this->get('/cookie/set')->assertCookie('User-Id', 'rifki')->assertCookie('Is-Member', 'true');
   }

   public function testGetCookie() {
        $this->withCookie('User-Id', 'rifki')->withCookie('Is-Member', 'true')->get('/cookie/get')->assertJson([
            'userId' => 'rifki',
            'isMember' => 'true'
        ]);
   }
}
