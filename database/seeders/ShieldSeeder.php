<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use BezhanSalleh\FilamentShield\Support\Utils;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;

class ShieldSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $generatePw = Hash::make('password');
        $tenants = '[]';
        $users = '[
        {"id":1,"name":"SuperAdmin","email":"superadmin@gmail.com","email_verified_at":null,"created_at":"2026-02-22T05:30:23.000000Z","updated_at":"2026-02-22T08:04:12.000000Z","password":"$2y$12$P6F6eTG4Ktj1fQ9fYTeJZuBT6XMRVuknZIN0bI\\/iwOAP6Izr.yxti","roles":["super_admin"]},
        {"id":2,"name":"Inventory Manager","email":"manager@gmail.com","email_verified_at":null,"created_at":"2026-02-23T00:19:43.000000Z","updated_at":"2026-02-23T00:19:43.000000Z","password":"$2y$12$m9GZeMZGbVqUZeUMvjp0m.vAfyP4KlGxqLSHxNPuWPsSolz5\\/9UQa","roles":["Inventory Officer"]}
        ]';
        $userTenantPivot = '[]';
        $rolesWithPermissions = '[{"name":"super_admin","guard_name":"web","permissions":["ViewAny:Category","View:Category","Create:Category","Update:Category","Delete:Category","Restore:Category","ForceDelete:Category","ForceDeleteAny:Category","RestoreAny:Category","Replicate:Category","Reorder:Category","ViewAny:Cause","View:Cause","Create:Cause","Update:Cause","Delete:Cause","Restore:Cause","ForceDelete:Cause","ForceDeleteAny:Cause","RestoreAny:Cause","Replicate:Cause","Reorder:Cause","ViewAny:Inventory","View:Inventory","Create:Inventory","Update:Inventory","Delete:Inventory","Restore:Inventory","ForceDelete:Inventory","ForceDeleteAny:Inventory","RestoreAny:Inventory","Replicate:Inventory","Reorder:Inventory","ViewAny:ProductIn","View:ProductIn","Create:ProductIn","Update:ProductIn","Delete:ProductIn","Restore:ProductIn","ForceDelete:ProductIn","ForceDeleteAny:ProductIn","RestoreAny:ProductIn","Replicate:ProductIn","Reorder:ProductIn","ViewAny:ProductItem","View:ProductItem","Create:ProductItem","Update:ProductItem","Delete:ProductItem","Restore:ProductItem","ForceDelete:ProductItem","ForceDeleteAny:ProductItem","RestoreAny:ProductItem","Replicate:ProductItem","Reorder:ProductItem","ViewAny:ProductOut","View:ProductOut","Create:ProductOut","Update:ProductOut","Delete:ProductOut","Restore:ProductOut","ForceDelete:ProductOut","ForceDeleteAny:ProductOut","RestoreAny:ProductOut","Replicate:ProductOut","Reorder:ProductOut","ViewAny:Source","View:Source","Create:Source","Update:Source","Delete:Source","Restore:Source","ForceDelete:Source","ForceDeleteAny:Source","RestoreAny:Source","Replicate:Source","Reorder:Source","ViewAny:Unit","View:Unit","Create:Unit","Update:Unit","Delete:Unit","Restore:Unit","ForceDelete:Unit","ForceDeleteAny:Unit","RestoreAny:Unit","Replicate:Unit","Reorder:Unit","ViewAny:User","View:User","Create:User","Update:User","Delete:User","Restore:User","ForceDelete:User","ForceDeleteAny:User","RestoreAny:User","Replicate:User","Reorder:User","ViewAny:Role","View:Role","Create:Role","Update:Role","Delete:Role","Restore:Role","ForceDelete:Role","ForceDeleteAny:Role","RestoreAny:Role","Replicate:Role","Reorder:Role","View:Dashboard","View:MyProfilePage","View:ProductInChart","View:ProductOutChart","View:ProductStat"]},{"name":"Inventory Officer","guard_name":"web","permissions":["ViewAny:Category","View:Category","Reorder:Category","ViewAny:Cause","View:Cause","Reorder:Cause","ViewAny:Inventory","View:Inventory","Reorder:Inventory","ViewAny:ProductIn","View:ProductIn","Reorder:ProductIn","ViewAny:ProductItem","View:ProductItem","Create:ProductItem","Update:ProductItem","Reorder:ProductItem","ViewAny:ProductOut","View:ProductOut","Reorder:ProductOut","ViewAny:Source","View:Source","Reorder:Source","ViewAny:Unit","View:Unit","Reorder:Unit","View:Dashboard","View:MyProfilePage"]}]';
        $directPermissions = '[]';

        // 1. Seed tenants first (if present)
        if (! blank($tenants) && $tenants !== '[]') {
            static::seedTenants($tenants);
        }

        // 2. Seed roles with permissions
        static::makeRolesWithPermissions($rolesWithPermissions);

        // 3. Seed direct permissions
        static::makeDirectPermissions($directPermissions);

        // 4. Seed users with their roles/permissions (if present)
        if (! blank($users) && $users !== '[]') {
            static::seedUsers($users);
        }

        // 5. Seed user-tenant pivot (if present)
        if (! blank($userTenantPivot) && $userTenantPivot !== '[]') {
            static::seedUserTenantPivot($userTenantPivot);
        }

        $this->command->info('Shield Seeding Completed.');
    }

    protected static function seedTenants(string $tenants): void
    {
        if (blank($tenantData = json_decode($tenants, true))) {
            return;
        }

        $tenantModel = '';
        if (blank($tenantModel)) {
            return;
        }

        foreach ($tenantData as $tenant) {
            $tenantModel::firstOrCreate(
                ['id' => $tenant['id']],
                $tenant
            );
        }
    }

    protected static function seedUsers(string $users): void
    {
        if (blank($userData = json_decode($users, true))) {
            return;
        }

        $userModel = 'App\Models\User';
        $tenancyEnabled = false;

        foreach ($userData as $data) {
            // Extract role/permission data before creating user
            $roles = $data['roles'] ?? [];
            $permissions = $data['permissions'] ?? [];
            $tenantRoles = $data['tenant_roles'] ?? [];
            $tenantPermissions = $data['tenant_permissions'] ?? [];
            unset($data['roles'], $data['permissions'], $data['tenant_roles'], $data['tenant_permissions']);

            $user = $userModel::firstOrCreate(
                ['email' => $data['email']],
                $data
            );

            // Handle tenancy mode - sync roles/permissions per tenant
            if ($tenancyEnabled && (! empty($tenantRoles) || ! empty($tenantPermissions))) {
                foreach ($tenantRoles as $tenantId => $roleNames) {
                    $contextId = $tenantId === '_global' ? null : $tenantId;
                    setPermissionsTeamId($contextId);
                    $user->syncRoles($roleNames);
                }

                foreach ($tenantPermissions as $tenantId => $permissionNames) {
                    $contextId = $tenantId === '_global' ? null : $tenantId;
                    setPermissionsTeamId($contextId);
                    $user->syncPermissions($permissionNames);
                }
            } else {
                // Non-tenancy mode
                if (! empty($roles)) {
                    $user->syncRoles($roles);
                }

                if (! empty($permissions)) {
                    $user->syncPermissions($permissions);
                }
            }
        }
    }

    protected static function seedUserTenantPivot(string $pivot): void
    {
        if (blank($pivotData = json_decode($pivot, true))) {
            return;
        }

        $pivotTable = '';
        if (blank($pivotTable)) {
            return;
        }

        foreach ($pivotData as $row) {
            $uniqueKeys = [];

            if (isset($row['user_id'])) {
                $uniqueKeys['user_id'] = $row['user_id'];
            }

            $tenantForeignKey = 'team_id';
            if (! blank($tenantForeignKey) && isset($row[$tenantForeignKey])) {
                $uniqueKeys[$tenantForeignKey] = $row[$tenantForeignKey];
            }

            if (! empty($uniqueKeys)) {
                DB::table($pivotTable)->updateOrInsert($uniqueKeys, $row);
            }
        }
    }

    protected static function makeRolesWithPermissions(string $rolesWithPermissions): void
    {
        if (blank($rolePlusPermissions = json_decode($rolesWithPermissions, true))) {
            return;
        }

        /** @var \Illuminate\Database\Eloquent\Model $roleModel */
        $roleModel = Utils::getRoleModel();
        /** @var \Illuminate\Database\Eloquent\Model $permissionModel */
        $permissionModel = Utils::getPermissionModel();

        $tenancyEnabled = false;
        $teamForeignKey = 'team_id';

        foreach ($rolePlusPermissions as $rolePlusPermission) {
            $tenantId = $rolePlusPermission[$teamForeignKey] ?? null;

            // Set tenant context for role creation and permission sync
            if ($tenancyEnabled) {
                setPermissionsTeamId($tenantId);
            }

            $roleData = [
                'name' => $rolePlusPermission['name'],
                'guard_name' => $rolePlusPermission['guard_name'],
            ];

            // Include tenant ID in role data (can be null for global roles)
            if ($tenancyEnabled && ! blank($teamForeignKey)) {
                $roleData[$teamForeignKey] = $tenantId;
            }

            $role = $roleModel::firstOrCreate($roleData);

            if (! blank($rolePlusPermission['permissions'])) {
                $permissionModels = collect($rolePlusPermission['permissions'])
                    ->map(fn ($permission) => $permissionModel::firstOrCreate([
                        'name' => $permission,
                        'guard_name' => $rolePlusPermission['guard_name'],
                    ]))
                    ->all();

                $role->syncPermissions($permissionModels);
            }
        }
    }

    public static function makeDirectPermissions(string $directPermissions): void
    {
        if (blank($permissions = json_decode($directPermissions, true))) {
            return;
        }

        /** @var \Illuminate\Database\Eloquent\Model $permissionModel */
        $permissionModel = Utils::getPermissionModel();

        foreach ($permissions as $permission) {
            if ($permissionModel::whereName($permission['name'])->doesntExist()) {
                $permissionModel::create([
                    'name' => $permission['name'],
                    'guard_name' => $permission['guard_name'],
                ]);
            }
        }
    }
}
