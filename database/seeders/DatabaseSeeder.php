<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;
use App\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            CategorySeeder::class,
        ]);

        // Assign Permissions to Roles
        $superAdmin = Role::where('name', 'Super Admin')->first();
        $chiefEditor = Role::where('name', 'Chief Editor')->first();
        $editor = Role::where('name', 'Editor')->first();
        $reporter = Role::where('name', 'Reporter')->first();

        $permissions = Permission::all();

        $superAdmin->permissions()->sync($permissions->pluck('id'));
        $chiefEditor->permissions()->sync($permissions->pluck('id'));
        $editor->permissions()->sync(Permission::whereIn('slug', [
            'create-articles',
            'edit-articles',
            'publish-articles',
        ])->pluck('id'));
        $reporter->permissions()->sync(Permission::where('slug', 'create-articles')->pluck('id'));


        // Create Admin User
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@siharam.com',
            'password' => Hash::make('password'),
            'role_id' => $superAdmin->id,
        ]);
    }
}