<?php

use App\Models\Role;
use App\Models\User;

test('vista publica index renderiza correctamente e incluye soporte de modo claro/oscuro', function () {
    $response = $this->get('/');
    $response->assertStatus(200);
    $response->assertSee('TecnoFix Solutions');
    $response->assertSee('Portal SoporTec');
    $response->assertSee('toggleTheme()', false);
    $response->assertSee("localStorage.getItem('theme')", false);
    $response->assertSee('html.light-mode', false);
});

test('vista privada dashboard renderiza correctamente para usuario autenticado e incluye soporte de modo claro/oscuro', function () {
    $role = Role::create(['nombre' => 'Administrador', 'descripcion' => 'Admin']);
    $user = User::create([
        'name' => 'Admin Test',
        'email' => 'admin@test.com',
        'password' => bcrypt('password'),
    ]);
    $user->forceFill(['role_id' => $role->id, 'email_verified_at' => now(), 'activo' => true])->save();

    $response = $this->actingAs($user)->get('/dashboard');
    $response->assertStatus(200);
    $response->assertSee("COLA ACTIVA DE \u{00D3}RDENES DE SERVICIO");
    $response->assertSee('toggleTheme()', false);
    $response->assertSee("localStorage.getItem('theme')", false);
    $response->assertSee('light-mode', false);
});

test('vista guest login incluye soporte de modo claro/oscuro', function () {
    $response = $this->get('/login');
    $response->assertStatus(200);
    $response->assertSee('toggleTheme()', false);
    $response->assertSee("localStorage.getItem('theme')", false);
    $response->assertSee('light-mode', false);
});
