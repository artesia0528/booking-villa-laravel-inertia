<?php

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Support\Facades\Hash;

test('admin seeder skips when password is not configured', function () {
    config(['admin.password' => null]);

    $this->seed(AdminSeeder::class);

    expect(User::query()->where('role', UserRole::Admin)->count())->toBe(0);
});

test('admin seeder creates an admin with the configured password', function () {
    config([
        'admin.email' => 'admin@example.com',
        'admin.name' => 'Admin',
        'admin.password' => 'secret-password',
    ]);

    $this->seed(AdminSeeder::class);

    $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();

    $this->assertModelExists($admin);

    expect($admin->role)->toBe(UserRole::Admin);
    expect(Hash::check('secret-password', $admin->password))->toBeTrue();
});
