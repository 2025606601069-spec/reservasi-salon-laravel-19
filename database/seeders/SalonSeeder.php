<?php

namespace Database\Seeders;

use App\Models\HairProduct;
use App\Models\Stylist;
use App\Models\Treatment;
use Illuminate\Database\Seeder;

class SalonSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Senior Stylist', 'Senior Stylist', 'Styling & haircut'],
            ['Hair Stylist / Kapster', 'Hair Stylist / Kapster', 'Haircut & styling'],
            ['Colorist', 'Colorist', 'Hair coloring'],
            ['Barber / Kapster Pria', 'Barber / Kapster Pria', 'Barbershop'],
        ] as [$name, $role, $specialty]) {
            Stylist::firstOrCreate(
                ['role' => $role],
                ['name' => $name, 'specialty' => $specialty, 'is_active' => true]
            );
        }

        foreach ([
            ['Potong Rambut Wanita', 'haircut', 45, 80000, 0],
            ['Potong Rambut Pria / Barbershop', 'haircut', 40, 65000, 0],
            ['Cuci & Blow Dry', 'haircut', 45, 70000, 0],
            ['Cat Rambut Satu Warna', 'coloring', 120, 250000, 35000],
            ['Highlight / Balayage', 'coloring', 180, 450000, 35000],
            ['Bleaching / Fashion Color', 'coloring', 180, 500000, 35000],
            ['Hair Spa', 'haircut', 60, 120000, 0],
            ['Hair Mask / Creambath', 'haircut', 60, 100000, 0],
            ['Smoothing / Keratin Treatment', 'haircut', 180, 400000, 0],
            ['Perm / Curly Styling', 'haircut', 150, 350000, 0],
        ] as [$name, $serviceType, $duration, $price, $extraFee]) {
            Treatment::firstOrCreate(
                ['name' => $name],
                [
                    'service_type' => $serviceType,
                    'duration_minutes' => $duration,
                    'price' => $price,
                    'extra_fee' => $extraFee,
                ]
            );
        }

        foreach ([
            ['Shampoo Anti-Ketombe', 65000],
            ['Shampoo Rambut Diwarnai', 85000],
            ['Hair Vitamin Kapsul', 35000],
            ['Hair Serum Anti-Kusut', 75000],
            ['Hair Tonic Penguat Akar', 90000],
            ['Pomade / Clay / Wax', 60000],
        ] as [$name, $price]) {
            HairProduct::firstOrCreate(
                ['name' => $name],
                ['price' => $price, 'stock' => 10]
            );
        }
    }
}
