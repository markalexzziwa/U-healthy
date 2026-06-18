<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@matrix.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create categories
        $categories = ['Antibiotics', 'Painkillers', 'Vitamins', 'First Aid'];
        foreach ($categories as $cat) {
            Category::create(['name' => $cat, 'slug' => \Str::slug($cat)]);
        }

        // Create sample products (optional)
        // Create sample suppliers
    }
}
