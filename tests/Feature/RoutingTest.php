<?php

namespace Tests\Feature;

use Tests\TestCase;

class RoutingTest extends TestCase
{
   public function testGet() {
        $this->get('/pzn')
            ->assertStatus(200)
            ->assertSeeText("Hello Programmer Zaman Now!");
   }

   public function testRedirect() {
        $this->get('/youtube')->assertRedirect('pzn');
   }

   public function testFallback() {
    $this->get('/tidakada')->assertSeeText("Ups, Halaman tidak ditemukan");
   }

   public function testRouteParameter() {
          $this->get('/products/1')
               ->assertSeeText("Product ID: 1");

          $this->get('/products/1/items/999')
               ->assertSeeText("Product ID: 1, Item ID: 999");
   }
}
