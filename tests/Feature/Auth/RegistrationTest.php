<?php

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function () {
    $response = $this->post('/register', [
        'first_name' => 'Test',
        'last_name' => 'User',
        'email' => 'test@example.com',
        'phone' => '07700900000',
        'postcode' => 'SW1A 1AA',
        'transmission' => 'manual',
        'subject' => 'Driving Lessons',
        'details' => 'I need lessons.',
        'avatar' => Illuminate\Http\UploadedFile::fake()->create('avatar.jpg', 100, 'image/jpeg'),
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));

    $user = \App\Models\User::where('email', 'test@example.com')->first();
    expect($user->is_approved)->toBe(0);
});
