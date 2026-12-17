<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;
use Shopper\CustomerGroups\Livewire\GroupDetail;
use Shopper\CustomerGroups\Models\CustomerGroup;
use Shopper\CustomerGroups\Tests\Stubs\User;
use Spatie\Permission\Models\Role;

beforeEach(function (): void {
    Gate::before(fn (): bool => true);
    $this->actingAs(User::factory()->create());
});

it('adds only customers to a group when team members are submitted', function (): void {
    $group = CustomerGroup::factory()->create();
    $customer = User::factory()->create();
    $admin = User::factory()->create();
    $admin->assignRole(Role::findOrCreate(config('shopper.admin.roles.admin')));

    Livewire::test(GroupDetail::class, ['group' => $group])
        ->call('addMembers', [$customer->id, $admin->id]);

    expect($group->customers()->pluck('user_id')->all())->toBe([$customer->id]);
});
