<?php

namespace Database\Seeders;

use App\Models\College;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $pass = Hash::make('admin1234');

        User::create([
            'name' => 'System Admin',
            'email' => 'admin@school.edu.ph',
            'password' => $pass,
            'role' => 'system_admin',
        ]);

        $colleges = [
            ['COE',   'College of Engineering'],
            ['CME',   'College of Management and Entrepreneurship'],
            ['CCICT', 'College of Computer, Information and Communications Technology'],
            ['COED',  'College of Education'],
            ['COT',   'College of Technology'],
            ['CAS',   'College of Arts and Sciences'],
        ];

        foreach ($colleges as [$code, $name]) {
            $college = College::create(['code' => $code, 'name' => $name]);

            User::create([
                'name' => "$code Admin",
                'email' => strtolower($code) . '@school.edu.ph',
                'password' => $pass,
                'college_id' => $college->id,
                'role' => 'college_admin',
            ]);

            $collegeSlug = strtolower($code);
            $items = [
                ["$code Shirt",   'Shirts',      350, ['S', 'M', 'L', 'XL'], "{$collegeSlug}-shirt.jpg"],
                ['Hoodie Jacket', 'Jackets',     850, ['S', 'M', 'L', 'XL'], "{$collegeSlug}-hoodie.jpg"],
                ['Cap',           'Accessories', 300, ['One size'], "{$collegeSlug}-cap.jpg"],
                ['ID Lace',       'Accessories', 100, ['One size'], "{$collegeSlug}-lanyard.jpg"],
            ];

            foreach ($items as [$pname, $cat, $price, $sizes, $image]) {
                $product = Product::create([
                    'college_id'  => $college->id,
                    'name'        => $pname,
                    'category'    => $cat,
                    'price'       => $price,
                    'description' => "Official {$college->name} merchandise.",
                    'image'       => $image,
                ]);

                foreach ($sizes as $size) {
                    $product->sizes()->create(['size' => $size, 'stock' => 20]);
                }
            }
        }
    }
}
