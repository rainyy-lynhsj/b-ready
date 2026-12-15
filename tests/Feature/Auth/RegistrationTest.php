<?php

test('registration screen can be rendered for account request', function () {
    $response = $this->get('/register');

    $response->assertOk();
    $response->assertSee('Request a B-READY Account');
});

test('new user registration creates pending account request', function () {
    $response = $this->post('/register', [
        'name' => 'Self Registering User',
        'email' => 'selfreg@gmail.com',
        'role' => 'teacher',
        'id_number' => 'DEPED-TEST-999',
    ]);

    $response->assertSessionHas('request_submitted');
    $this->assertGuest();
});

test('trainer account request does not require a school or teacher number', function () {
    $response = $this->post('/register', [
        'last_name' => 'Montano',
        'first_name' => 'Adriane',
        'middle_name' => 'O',
        'email' => 'trainer-request@example.com',
        'role' => 'trainer',
    ]);

    $response->assertSessionHas('request_submitted');
    $this->assertGuest();
});

test('teacher account request requires a school or teacher number', function () {
    $response = $this->from('/register')->post('/register', [
        'last_name' => 'Montano',
        'first_name' => 'Adriane',
        'email' => 'teacher-request@example.com',
        'role' => 'teacher',
    ]);

    $response->assertRedirect('/register');
    $response->assertSessionHasErrors('id_number');
});
