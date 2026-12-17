<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $modules = config('permissions.modules');

        foreach ($modules as $key => $module) {
            foreach ($module['actions'] as $action) {
                Permission::updateOrCreate(
                    ['slug' => "{$key}.{$action}"],
                    [
                        'name' => $module['label'] . ' — ' . ucfirst($action),
                        'group' => $key,
                    ]
                );
            }
        }

        $allPermissionIds = Permission::pluck('id');

        foreach (config('permissions.roles') as $slug => $definition) {
            $role = Role::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $definition['name'],
                    'description' => $definition['description'],
                ]
            );

            $permissionIds = $definition['permissions'] === '*'
                ? $allPermissionIds
                : Permission::whereIn('slug', $definition['permissions'])->pluck('id');

            $role->permissions()->sync($permissionIds);
        }
    }
}
