<?php

namespace Tests\Feature;

use App\Models\Aprendiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_instructor_can_view_aprendices_but_cannot_delete(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $aprendiz = Aprendiz::factory()->create();

        $this->actingAs($instructor)
            ->get(route('aprendices.index'))
            ->assertOk();

        $this->actingAs($instructor)
            ->delete(route('aprendices.destroy', $aprendiz))
            ->assertForbidden();
    }

    public function test_aprendiz_cannot_access_create_or_admin_routes(): void
    {
        $aprendiz = User::factory()->create(['role' => 'aprendiz']);

        $this->actingAs($aprendiz)
            ->get(route('aprendices.create'))
            ->assertForbidden();

        $this->actingAs($aprendiz)
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_admin_cannot_delete_self(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertRedirect();

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
