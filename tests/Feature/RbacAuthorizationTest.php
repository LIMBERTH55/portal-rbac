<?php

use App\Models\Nota;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

test('role permission matrix is seeded', function () {
    $admin = User::where('email', 'admin@uatf.edu.bo')->firstOrFail();
    $docente = User::where('email', 'huascar@uatf.edu.bo')->firstOrFail();
    $estudiante = User::where('email', 'juan@uatf.edu.bo')->firstOrFail();

    expect($admin->hasRole('admin'))->toBeTrue()
        ->and($admin->can('gestionar-roles'))->toBeTrue()
        ->and($docente->hasRole('docente'))->toBeTrue()
        ->and($docente->can('ver-todas-las-notas'))->toBeTrue()
        ->and($docente->can('gestionar-roles'))->toBeFalse()
        ->and($estudiante->hasRole('estudiante'))->toBeTrue()
        ->and($estudiante->can('crear-notas'))->toBeTrue()
        ->and($estudiante->can('ver-usuarios'))->toBeFalse();
});

test('students only see their own notes', function () {
    $student = User::where('email', 'juan@uatf.edu.bo')->firstOrFail();
    $otherUser = User::factory()->create();

    $ownNote = $student->notas()->create([
        'titulo' => 'Nota propia',
        'contenido' => 'Contenido propio',
    ]);

    $otherNote = $otherUser->notas()->create([
        'titulo' => 'Nota ajena',
        'contenido' => 'Contenido ajeno',
    ]);

    $this->actingAs($student)
        ->get(route('notas.index'))
        ->assertOk()
        ->assertSee($ownNote->titulo)
        ->assertDontSee($otherNote->titulo);
});

test('users cannot access notes owned by others without global note permission', function () {
    $student = User::where('email', 'juan@uatf.edu.bo')->firstOrFail();
    $otherUser = User::factory()->create();

    $otherNote = $otherUser->notas()->create([
        'titulo' => 'Nota ajena',
        'contenido' => 'Contenido ajeno',
    ]);

    $this->actingAs($student)
        ->get(route('notas.show', $otherNote))
        ->assertForbidden();
});

test('teachers can see notes from all users', function () {
    $teacher = User::where('email', 'huascar@uatf.edu.bo')->firstOrFail();
    $student = User::where('email', 'juan@uatf.edu.bo')->firstOrFail();

    $studentNote = $student->notas()->create([
        'titulo' => 'Nota de estudiante',
        'contenido' => 'Contenido',
    ]);

    $this->actingAs($teacher)
        ->get(route('notas.index'))
        ->assertOk()
        ->assertSee($studentNote->titulo)
        ->assertSee($student->name);
});

test('only users with role management permission can update roles', function () {
    $admin = User::where('email', 'admin@uatf.edu.bo')->firstOrFail();
    $teacher = User::where('email', 'huascar@uatf.edu.bo')->firstOrFail();
    $student = User::where('email', 'juan@uatf.edu.bo')->firstOrFail();

    $this->actingAs($teacher)
        ->patch(route('admin.users.roles.update', $student), [
            'roles' => ['docente'],
        ])
        ->assertForbidden();

    $this->actingAs($admin)
        ->patch(route('admin.users.roles.update', $student), [
            'roles' => ['docente'],
        ])
        ->assertRedirect(route('admin.users.index'));

    expect($student->refresh()->hasRole('docente'))->toBeTrue()
        ->and($student->hasRole('estudiante'))->toBeFalse();
});
