<?php

namespace Tests\Feature;

use App\Filament\Resources\RoleResource\Pages\CreateRole;
use App\Filament\Resources\RoleResource\Pages\ListRoles;
use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Filament\Resources\UserResource\Pages\EditUser;
use App\Filament\Resources\UserResource\Pages\ListUsers;
use App\Models\User;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UserAndRoleResourceTest extends TestCase
{
    public function test_admin_can_view_user_list(): void
    {
        $admin = $this->makeAdmin();
        User::factory()->count(2)->create();

        $this->actingAs($admin);

        Livewire::test(ListUsers::class)->assertSuccessful();
    }

    public function test_staff_cannot_access_user_management(): void
    {
        $staff = $this->makeStaff();

        $this->actingAs($staff);

        $response = $this->get('/admin/users');

        $response->assertForbidden();
    }

    public function test_manager_cannot_access_user_management(): void
    {
        $manager = $this->makeManager();

        $this->actingAs($manager);

        $response = $this->get('/admin/users');

        $response->assertForbidden();
    }

    public function test_admin_can_create_user_with_role(): void
    {
        $admin = $this->makeAdmin();
        $role  = Role::where('name', 'staff')->first();

        $this->actingAs($admin);

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name'     => 'New Staff',
                'email'    => 'staff2@example.com',
                'password' => 'Password123!',
                'roles'    => [$role->id],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('users', ['email' => 'staff2@example.com']);

        $user = User::where('email', 'staff2@example.com')->first();
        $this->assertTrue($user->hasRole('staff'));
    }

    public function test_create_user_requires_unique_email(): void
    {
        $admin = $this->makeAdmin();
        User::factory()->create(['email' => 'exists@example.com']);

        $this->actingAs($admin);

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name'     => 'Duplicate',
                'email'    => 'exists@example.com',
                'password' => 'Password123!',
            ])
            ->call('create')
            ->assertHasFormErrors(['email' => 'unique']);
    }

    public function test_admin_can_update_user_role(): void
    {
        $admin = $this->makeAdmin();
        $user  = User::factory()->create();
        $user->assignRole('staff');

        $managerRole = Role::where('name', 'manager')->first();

        $this->actingAs($admin);

        Livewire::test(EditUser::class, ['record' => $user->id])
            ->fillForm(['roles' => [$managerRole->id]])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertTrue($user->fresh()->hasRole('manager'));
        $this->assertFalse($user->fresh()->hasRole('staff'));
    }

    public function test_admin_can_view_role_list(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin);

        Livewire::test(ListRoles::class)->assertSuccessful();
    }

    public function test_admin_can_create_role_with_permissions(): void
    {
        $admin       = $this->makeAdmin();
        $permission  = Permission::where('name', 'view-products')->first();

        $this->actingAs($admin);

        Livewire::test(CreateRole::class)
            ->fillForm([
                'name'        => 'viewer',
                'guard_name'  => 'web',
                'permissions' => [$permission->id],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('roles', ['name' => 'viewer']);

        $role = Role::where('name', 'viewer')->first();
        $this->assertTrue($role->hasPermissionTo('view-products'));
    }

    public function test_staff_cannot_access_role_management(): void
    {
        $staff = $this->makeStaff();

        $this->actingAs($staff);

        $response = $this->get('/admin/roles');

        $response->assertForbidden();
    }
}
