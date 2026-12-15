<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertOk()
        ->assertSee('images/b-ready-logo.png')
        ->assertSee('Welcome back')
        ->assertSee('Prepare today.')
        ->assertSee('Protect tomorrow.')
        ->assertSee('B-READY Account')
        ->assertSee('lg:grid-cols-[minmax(520px,64%)_minmax(380px,36%)]', false);
});

test('homepage sends guests directly to login', function () {
    $this->get('/')
        ->assertRedirect(route('login'));
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create(['role' => 'teacher']);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('teacher.dashboard', absolute: false));
});

test('trainer login goes directly to trainer dashboard', function () {
    $trainer = User::factory()->create(['role' => 'trainer']);

    $this->post('/login', [
        'email' => $trainer->email,
        'password' => 'password',
    ])->assertRedirect(route('trainer.dashboard', absolute: false));

    $this->get(route('trainer.dashboard'))->assertOk();
});

test('teachers opening the trainer dashboard can return to their own workspace or sign out', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);

    $this->actingAs($teacher)->get(route('trainer.dashboard'))
        ->assertForbidden()
        ->assertSee('You are signed in as Teacher')
        ->assertSee('Go to my dashboard')
        ->assertSee('Sign out');

    $this->assertAuthenticatedAs($teacher);
    $this->get(route('dashboard'))->assertRedirect(route('teacher.dashboard'));
});

test('a missing demo account can sign in on a fresh database', function (string $role, string $email) {
    $this->assertDatabaseMissing('users', ['email' => $email]);

    $this->post('/login', [
        'email' => $email,
        'password' => 'password',
    ])->assertRedirect(route("{$role}.dashboard", absolute: false));

    $user = User::where('email', $email)->sole();
    expect($user->role)->toBe($role);
    expect(Hash::check('password', $user->password))->toBeTrue();
    $this->assertAuthenticatedAs($user);
    $this->get(route("{$role}.dashboard"))->assertOk();
})->with([
    'trainer' => ['trainer', 'trainer@example.com'],
    'teacher' => ['teacher', 'teacher@example.com'],
]);

test('homepage sends authenticated users to the dashboard for their role', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);
    $this->actingAs($teacher)
        ->get('/')
        ->assertRedirect(route('teacher.dashboard'));

    $trainer = User::factory()->create(['role' => 'trainer']);
    $this->actingAs($trainer)
        ->get('/')
        ->assertRedirect(route('trainer.dashboard'));
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect(route('login'));
});
