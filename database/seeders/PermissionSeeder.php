<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // Article Permissions
            ['name' => 'Create Articles', 'slug' => 'create-articles'],
            ['name' => 'Edit Articles', 'slug' => 'edit-articles'],
            ['name' => 'Delete Articles', 'slug' => 'delete-articles'],
            ['name' => 'Publish Articles', 'slug' => 'publish-articles'],
            ['name' => 'Unpublish Articles', 'slug' => 'unpublish-articles'],

            // Breaking News Permissions
            ['name' => 'Manage Breaking News', 'slug' => 'manage-breaking-news'],

            // Homepage Priority Permissions
            ['name' => 'Manage Homepage Priority', 'slug' => 'manage-homepage-priority'],

            // Multi-Domain Permissions
            ['name' => 'Manage Multi-Domain Content', 'slug' => 'manage-multi-domain-content'],

            // User Management Permissions
            ['name' => 'Manage Users', 'slug' => 'manage-users'],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }
    }
}