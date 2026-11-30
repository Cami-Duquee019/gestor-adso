<?php

namespace Tests\Feature;

use App\Models\Aprendiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AprendizCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_aprendiz_can_be_created_and_invalid_data_is_rejected(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'instructor']));

        $this->get(route('aprendices.create'))
            ->assertOk()
            ->assertSee('Guardar aprendiz');

        $data = [
            'nombre' => 'Camila Duque',
            'documento' => '1234567890',
            'correo' => 'camila@example.test',
            'ficha_id' => '',
        ];

        $this->post(route('aprendices.store'), $data)
            ->assertRedirect(route('aprendices.index'))
            ->assertSessionHas('ok', 'Aprendiz creado correctamente.');

        $this->assertDatabaseHas('aprendices', [
            'documento' => '1234567890',
            'correo' => 'camila@example.test',
            'ficha_id' => null,
        ]);

        $this->from(route('aprendices.create'))
            ->post(route('aprendices.store'), [
                'nombre' => '',
                'documento' => '1234567891',
                'correo' => 'no-es-un-correo',
            ])
            ->assertRedirect(route('aprendices.create'))
            ->assertSessionHasErrors([
                'nombre' => 'El nombre es obligatorio.',
                'correo' => 'El correo no es válido.',
            ]);

        $this->from(route('aprendices.create'))
            ->post(route('aprendices.store'), [
                'nombre' => 'Otro aprendiz',
                'documento' => '1234567890',
                'correo' => 'camila@example.test',
            ])
            ->assertSessionHasErrors([
                'documento' => 'El documento ya existe.',
                'correo' => 'El correo ya existe.',
            ]);
    }

    public function test_aprendiz_can_be_updated_without_false_unique_errors(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'instructor']));

        $aprendiz = Aprendiz::factory()->create([
            'nombre' => 'Nombre existente',
            'documento' => '1234567890',
            'correo' => 'camila@example.test',
        ]);

        $this->get(route('aprendices.edit', $aprendiz))
            ->assertOk()
            ->assertSee('value="Nombre existente"', false)
            ->assertSee('Actualizar aprendiz');

        $this->put(route('aprendices.update', $aprendiz), [
            'nombre' => 'Nombre actualizado',
            'documento' => $aprendiz->documento,
            'correo' => $aprendiz->correo,
            'ficha_id' => 123456,
        ])
            ->assertRedirect(route('aprendices.index'))
            ->assertSessionHas('ok', 'Aprendiz actualizado correctamente.');

        $this->assertDatabaseHas('aprendices', [
            'id' => $aprendiz->id,
            'nombre' => 'Nombre actualizado',
            'ficha_id' => 123456,
        ]);

        $otroAprendiz = Aprendiz::factory()->create();

        $this->put(route('aprendices.update', $aprendiz), [
            'nombre' => 'Nombre actualizado',
            'documento' => $otroAprendiz->documento,
            'correo' => $otroAprendiz->correo,
            'ficha_id' => '',
        ])
            ->assertSessionHasErrors([
                'documento' => 'El documento ya existe.',
                'correo' => 'El correo ya existe.',
            ]);
    }

    public function test_index_filters_by_name_or_document_and_keeps_filter_in_pagination(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'instructor']));

        Aprendiz::factory()->create([
            'nombre' => 'Estudiante coincidente',
            'documento' => '1234567890',
        ]);
        Aprendiz::factory()->create([
            'nombre' => 'Otro estudiante',
            'documento' => '9876543210',
        ]);

        for ($i = 0; $i < 10; $i++) {
            Aprendiz::factory()->create([
                'nombre' => "Estudiante coincidente {$i}",
            ]);
        }

        $this->get(route('aprendices.index', ['q' => 'coincidente']))
            ->assertOk()
            ->assertSee('Estudiante coincidente')
            ->assertDontSee('9876543210')
            ->assertSee('q=coincidente')
            ->assertSee('page=2');

        $this->get(route('aprendices.index', ['q' => '9876543210']))
            ->assertOk()
            ->assertSee('Otro estudiante')
            ->assertDontSee('Estudiante coincidente');
    }

    public function test_aprendiz_can_be_deleted(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $aprendiz = Aprendiz::factory()->create();

        $this->from(route('aprendices.index'))
            ->delete(route('aprendices.destroy', $aprendiz))
            ->assertRedirect(route('aprendices.index'))
            ->assertSessionHas('ok', 'Aprendiz eliminado correctamente.');

        $this->assertDatabaseMissing('aprendices', ['id' => $aprendiz->id]);
    }

    public function test_only_implemented_resource_routes_are_registered(): void
    {
        $this->assertTrue(app('router')->has('aprendices.index'));
        $this->assertTrue(app('router')->has('aprendices.create'));
        $this->assertTrue(app('router')->has('aprendices.store'));
        $this->assertTrue(app('router')->has('aprendices.edit'));
        $this->assertTrue(app('router')->has('aprendices.update'));
        $this->assertTrue(app('router')->has('aprendices.destroy'));
        $this->assertFalse(app('router')->has('aprendices.show'));
    }
}
