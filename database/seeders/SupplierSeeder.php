<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'ABC Suppliers Ltd.',
                'phone' => '01711000001',
            ],
            [
                'name' => 'Global Trade Corporation',
                'phone' => '01711000002',
            ],
            [
                'name' => 'Prime Enterprise',
                'phone' => '01711000003',
            ],
            [
                'name' => 'Tech Distribution BD',
                'phone' => '01711000004',
            ],
            [
                'name' => 'Green Supply House',
                'phone' => '01711000005',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}
