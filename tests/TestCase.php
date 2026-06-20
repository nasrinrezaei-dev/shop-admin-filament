<?php

namespace Tests;

use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    protected function makeAdmin(): \App\Models\User
    {
        $user = \App\Models\User::factory()->create();
        $user->assignRole('admin');

        return $user;
    }

    protected function makeManager(): \App\Models\User
    {
        $user = \App\Models\User::factory()->create();
        $user->assignRole('manager');

        return $user;
    }

    protected function makeStaff(): \App\Models\User
    {
        $user = \App\Models\User::factory()->create();
        $user->assignRole('staff');

        return $user;
    }
}
