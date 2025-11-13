<?php

namespace Tests\Feature;

use Tests\TestCase;

class InputControllerTest extends TestCase
{
    public function testInput() {
        $this->get('/input/hello?name=Rifki')->assertSeeText('Hello Rifki');
        $this->post('/input/hello', ['name' => 'Rifki'])->assertSeeText('Hello Rifki');
    }

    public function testInput2() {
        $this->get('/input/hello?name=rifki')->assertSeeText('Hello rifki');
    }

    public function testInputAll() {
        $this->post('/input/hello/input', [
            'name' => [
                "first" => "Rifki",
                "last" => "Afandi"
            ]
        ])->assertSeeText('name')->assertSeeText('first')
            ->assertSeeText('last')->assertSeeText('Rifki')
            ->assertSeeText('Afandi');
    }

    public function testInputType() {
        $this->post('/input/type', [
            'name' => 'Rifki',
            'married' => 'true',
            'birth_date' => '1990-10-21'
        ])->assertSeeText('Rifki')->assertSeeText('true')->assertSeeText('1990-10-21'); 
    }

    public function testFilterOnly() {
        $this->post('/input/filter/only', [
            'name' => [
                'first' => 'Rifki',
                'middle' => 'Jaya',
                'last' => 'Afandi',
            ]
        ])->assertSeeText('Rifki')->assertSeeText('Afandi')->assertDontSeeText('Jaya');
    }

    public function testFilterExcept() {
        $this->post('/input/filter/except', [
            'username' => 'rifkiafandi',
            'admin' => 'true',
            'password' => 'rahasia'
        ])->assertSeeText('rifkiafandi')->assertSeeText('rahasia')->assertDontSeeText('admin');
    }

    public function testFilterMerge() {
        $this->post('/input/filter/merge', [
            'username' => 'rifkiafandi',
            'admin' => 'true',
            'password' => 'rahasia'
        ])->assertSeeText('rifkiafandi')->assertSeeText('rahasia')->assertSeeText('admin')->assertSeeText('false');
    }
}
