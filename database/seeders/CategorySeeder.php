<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('categories')->truncate();
        Schema::enableForeignKeyConstraints();

        $categories = [
            'செய்திகள்',
            'விளையாட்டு',
            'பொழுதுபோக்கு',
            'தொழில்நுட்பம்',
            'சினிமா',
            'ஜோதிடம்',
        ];

        foreach ($categories as $category) {
            $slug = Str::slug($category);

            DB::table('categories')->insert([
                'name' => $category,
                'slug' => $slug ?: rawurlencode($category),
            ]);
        }
    }
}