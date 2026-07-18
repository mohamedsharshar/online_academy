<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Enums\Roles;
use App\Enums\Permissions;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->artisan('db:seed', ['--class' => 'RolesSeeder']);
        $this->artisan('db:seed', ['--class' => 'PermissionsSeeder']);
        $this->artisan('db:seed', ['--class' => 'RolePermissionSeeder']);
    }

    public function test_allows_super_admin_to_bypass_permissions()
    {
        $superAdmin = User::factory()->create(['status' => 'active', 'uuid' => Str::uuid()]);
        $superAdmin->assignRole(Roles::SUPER_ADMIN->value);

        $this->assertTrue($superAdmin->hasPermissionTo(Permissions::DASHBOARD_VIEW->value));
    }

    public function test_prevents_students_from_accessing_admin_dashboard()
    {
        $student = User::factory()->create(['status' => 'active', 'uuid' => Str::uuid()]);
        $student->assignRole(Roles::STUDENT->value);

        $this->assertFalse($student->hasRole(Roles::ADMIN->value));
        $this->assertFalse($student->hasPermissionTo(Permissions::CMS_VIEW->value));
    }

    public function test_allows_teachers_to_create_courses()
    {
        $teacher = User::factory()->create(['status' => 'active', 'uuid' => Str::uuid()]);
        $teacher->assignRole(Roles::TEACHER->value);

        $this->assertTrue($teacher->hasPermissionTo(Permissions::COURSES_CREATE->value));
    }

    public function test_logs_authorization_service_actions()
    {
        $user = User::factory()->create(['status' => 'active', 'uuid' => Str::uuid()]);
        $service = app(\App\Services\AuthorizationService::class);
        
        $this->actingAs($user); // Needed for auth()->id() inside ActivityLog
        $service->assignRoleToUser($user, Roles::STUDENT->value);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'Role Assigned to User',
            'model' => User::class,
            'model_id' => $user->id,
        ]);
    }
}
