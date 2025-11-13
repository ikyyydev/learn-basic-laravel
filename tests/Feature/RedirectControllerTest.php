<?php

namespace Tests\Feature;

use Tests\TestCase;

class RedirectControllerTest extends TestCase
{
    public function testRedirect() {
        $this->get('/redirect/from')->assertRedirect('/redirect/to'); 
    }    

    public function testRedirectName() {
        $this->get('/redirect/name')->assertRedirect('/redirect/name/Rifki');
    }
    public function testRedirectAction() {
        $this->get('/redirect/action')->assertRedirect('/redirect/name/Rifki');
    }
    
    public function testRedirectAway() {
        $this->get('/redirect/portofolio')->assertRedirect('https://portofolio-v1.netlify.app/');
    }
}
