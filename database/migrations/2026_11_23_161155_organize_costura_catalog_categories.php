<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $categories = [
            ['name' => 'Dress', 'slug' => 'dress', 'collection' => 'woman'],
            ['name' => 'Set & Tunik', 'slug' => 'set-tunik', 'collection' => 'woman'],
            ['name' => 'Blouse', 'slug' => 'blouse', 'collection' => 'woman'],
            ['name' => 'Kebaya', 'slug' => 'kebaya', 'collection' => 'woman'],

            ['name' => 'Koko', 'slug' => 'koko', 'collection' => 'men'],
            ['name' => 'Shirt', 'slug' => 'shirt', 'collection' => 'men'],

            ['name' => 'Dress Anak', 'slug' => 'dress-anak', 'collection' => 'kids'],
            ['name' => 'Koko Anak', 'slug' => 'koko-anak', 'collection' => 'kids'],

            ['name' => 'Sarimbit', 'slug' => 'sarimbit', 'collection' => 'family'],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->updateOrInsert(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'collection' => $category['collection'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }

    public function down(): void
    {
        $slugs = [
            'set-tunik',
            'blouse',
            'koko',
            'shirt',
            'dress-anak',
            'koko-anak',
            'sarimbit',
        ];

        DB::table('categories')
            ->whereIn('slug', $slugs)
            ->whereDoesntHave('services')
            ->delete();
    }
};
