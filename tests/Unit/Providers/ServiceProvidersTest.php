<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;
use Laravel\Fortify\Contracts\ResetsUserPasswords;
use Laravel\Fortify\Features;

it('uses a stronger password policy in production', function (): void {
    app()->instance('env', 'production');

    expect(Password::default()->appliedRules())->toMatchArray([
        'min' => 12,
        'mixedCase' => true,
        'letters' => true,
        'numbers' => true,
        'symbols' => true,
        'uncompromised' => true,
    ]);
});

it('limits login attempts by username and IP address', function (): void {
    $request = Request::create('/login', 'POST', ['email' => 'TEST@example.com']);
    $request->server->set('REMOTE_ADDR', '192.0.2.1');

    $loginLimiter = RateLimiter::limiter('login');

    expect($loginLimiter)->not->toBeNull();

    $limit = $loginLimiter($request);

    expect($limit->key)->toBe('test@example.com|192.0.2.1')
        ->and($limit->maxAttempts)->toBe(5)
        ->and($limit->decaySeconds)->toBe(60);
});

it('uses the application password reset route instead of Fortify resets', function (): void {
    expect(config('fortify.features'))
        ->not->toContain(Features::resetPasswords())
        ->and(app()->bound(ResetsUserPasswords::class))->toBeFalse()
        ->and(route('password.store'))->toBe(url('/reset-password'));
});
