<?php

namespace Tests\Feature;

use App\Data\Foo;
use App\Data\Person;
use Tests\TestCase;

class ServiceContainerTest extends TestCase
{
    public function testDependencyInjection() {
        $foo = $this->app->make(Foo::class);
        $foo2 = $this->app->make(Foo::class);


        self::assertEquals("Foo", $foo->foo());
        self::assertEquals("Foo", $foo2->foo());
        self::assertNotSame($foo, $foo2);
    }

    public function testBind() {
        $this->app->bind(Person::class, function ($app) {
            return new Person("Rifki", "Afandi");
        });

        $person1 = $this->app->make(Person::class);
        $person2 = $this->app->make(Person::class);

        self::assertEquals("Rifki", $person1->firstName);
        self::assertEquals("Rifki", $person2->firstName);
        self::assertNotSame($person1, $person2);
    }


    public function testSingleton() {
        $this->app->singleton(Person::class, function ($app) {
            return new Person("Rifki", "Afandi");
        });

        $person1 = $this->app->make(Person::class);
        $person2 = $this->app->make(Person::class);

        self::assertEquals("Rifki", $person1->firstName);
        self::assertEquals("Rifki", $person2->firstName);
        self::assertSame($person1, $person2);
    }

    public function testInstance() {
        $person = new Person("Rifki", "Afandi");
        $this->app->instance(Person::class, $person);

        $person1 = $this->app->make(Person::class);
        $person2 = $this->app->make(Person::class);
        $person3 = $this->app->make(Person::class);
        $person4 = $this->app->make(Person::class);

        self::assertEquals("Rifki", $person1->firstName);
        self::assertEquals("Rifki", $person2->firstName);
        self::assertSame($person1, $person2);
    }

}
