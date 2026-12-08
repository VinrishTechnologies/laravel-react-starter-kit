<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('to array', function (): void {
    $user = User::factory()->create()->refresh();

    expect(array_keys($user->toArray()))
        ->toBe([
            'id',
            'name',
            'email',
            'email_verified_at',
            'two_factor_confirmed_at',
            'created_at',
            'updated_at',
        ]);
});

test('reuses the default password hash', function (): void {
    $firstUser = User::factory()->make();
    $secondUser = User::factory()->make();

    expect($secondUser->password)->toBe($firstUser->password)
        ->and(Hash::check('password', $firstUser->password))->toBeTrue();
});
