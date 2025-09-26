<?php

namespace Database\Seeders;

use App\Models\adminMeta;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $commandArrays = [
            [
                "parent" => "allowed_access",
                "key"    => "Services Management",
                "value"  => 1,
            ],

            [
                "parent" => "allowed_access",
                "key"    => "Partner Management",
                "value"  => 1,
            ],
            [
                "parent" => "allowed_access",
                "key"    => "User Management",
                "value"  => 1,
            ],
            [
                "parent" => "allowed_access",
                "key"    => "Country Management",
                "value"  => 1,
            ],
            [
                "parent" => "allowed_access",
                "key"    => "News Management",
                "value"  => 1,
            ],
            [
                "parent" => "allowed_access",
                "key"    => "Booking Management",
                "value"  => 1,
            ],
            [
                "parent" => "allowed_access",
                "key"    => "Transaction Management",
                "value"  => 1,
            ],
            [
                "parent" => "allowed_access",
                "key"    => "Testimonial Management",
                "value"  => 1,
            ],
            [
                "parent" => "allowed_access",
                "key"    => "Web Settings",
                "value"  => 1,
            ],
        ];


        foreach ($commandArrays as $key => $item) {
            $new = new adminMeta();
            $new->admin_id = 1;
            $new->parent = $item['parent'];
            $new->key = $item['key'];
            $new->value = $item['value'];
            $new->save();
        }
    }
}
