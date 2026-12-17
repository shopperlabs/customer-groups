<?php

declare(strict_types=1);

use Shopper\CustomerGroups\Tests\Stubs\User;
use Shopper\CustomerGroups\Tests\TestCase;

uses(TestCase::class)->in(__DIR__);

function createCustomer(string $email = 'jane@example.com'): int
{
    return User::factory()->create(['email' => $email])->id;
}
