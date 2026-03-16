<?php

namespace Tests\Unit\Unit\Filament;

use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_resource_creation()
    {
        $this->assertInstanceOf(Resource::class, new UserResource());
    }

    public function test_resource_model()
    {
        $this->assertEquals(User::class, UserResource::getModel());
    }
}
