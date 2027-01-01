<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class IdentityTablesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Categories
        $categories = [
            ['name' => 'Medical & Laboratory Equipment', 'slug' => 'medical-laboratory-equipment', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'IVD & Diagnostic Products', 'slug' => 'IVD-diagnostic-products', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Microbiology Supplies', 'slug' => 'microbiology-supplies', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Medical Consumables & Disposables', 'slug' => 'medical-consumables-disposables', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Infection Prevention & Control', 'slug' => 'infection-prevention-control', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Dialysis Products', 'slug' => 'dialysis-products', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Veterinary Products', 'slug' => 'veterinary-products', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Dental Products', 'slug' => 'dental-products', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Pharmaceuticals', 'slug' => 'pharmaceuticals', 'created_at' => now(), 'updated_at' => now()],

            ];
        DB::table('categories')->insert($categories);

        // 2. Brands

        DB::table('brands')->insert([
            [
                'name' => 'Apple',
                'slug' => 'apple',
                'created_at' => now(),
                'updated_at' => now(),
             ],
            
        ]);

        // 3. Units of Measurement (UoM)
        $units = [
        ['name' => 'Pieces', 'short_name' => 'PCS', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Units', 'short_name' => 'UNIT', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Dozens', 'short_name' => 'DZ', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Pairs', 'short_name' => 'PAIR', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Package', 'short_name' => 'PK', 'created_at' => now(), 'updated_at' => now()],//12 biscuit packets wrapped together
        ['name' => 'Boxes', 'short_name' => 'BOX', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Carton', 'short_name' => 'CTN', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Bundle', 'short_name' => 'BDL', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Roll', 'short_name' => 'ROLL', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Set', 'short_name' => 'SET', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Tube', 'short_name' => 'TUBE', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Sack', 'short_name' => 'SACK', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Drum', 'short_name' => 'DRUM', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Pail', 'short_name' => 'PAIL', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Barrel', 'short_name' => 'BARREL', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Quart', 'short_name' => 'QT', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Pint', 'short_name' => 'PT', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Cup', 'short_name' => 'CUP', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Fluid Ounce', 'short_name' => 'FL OZ', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Teaspoon', 'short_name' => 'TSP', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Tablespoon', 'short_name' => 'TBS', 'created_at' => now(), 'updated_at' => now()],

        // Weight
        ['name' => 'Milligram', 'short_name' => 'MG', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Gram', 'short_name' => 'G', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Kilogram', 'short_name' => 'KG', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Metric Ton', 'short_name' => 'TON', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Ounce', 'short_name' => 'OZ', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Pound', 'short_name' => 'LB', 'created_at' => now(), 'updated_at' => now()],

        // Volume
        ['name' => 'Milliliter', 'short_name' => 'ML', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Liter', 'short_name' => 'LTR', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Cubic Meter', 'short_name' => 'M³', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Cubic Centimeter', 'short_name' => 'CM³', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Gallon', 'short_name' => 'GAL', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Pint', 'short_name' => 'PT', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Quart', 'short_name' => 'QT', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Fluid Ounce', 'short_name' => 'FL OZ', 'created_at' => now(), 'updated_at' => now()],

        // Length
        ['name' => 'Millimeter', 'short_name' => 'MM', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Centimeter', 'short_name' => 'CM', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Meter', 'short_name' => 'M', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Kilometer', 'short_name' => 'KM', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Inch', 'short_name' => 'IN', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Foot', 'short_name' => 'FT', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Yard', 'short_name' => 'YD', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Mile', 'short_name' => 'MI', 'created_at' => now(), 'updated_at' => now()],

        // Area
        // ['name' => 'Square Meter', 'short_name' => 'M²', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Square Foot', 'short_name' => 'FT²', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Acre', 'short_name' => 'AC', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Hectare', 'short_name' => 'HA', 'created_at' => now(), 'updated_at' => now()],

        // Construction
        ['name' => 'Bags', 'short_name' => 'BAG', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Sheet', 'short_name' => 'SHEET', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Rod', 'short_name' => 'ROD', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Tube', 'short_name' => 'TUBE', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Coil', 'short_name' => 'COIL', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Drum', 'short_name' => 'DRUM', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Sack', 'short_name' => 'SACK', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Pallet', 'short_name' => 'PALLET', 'created_at' => now(), 'updated_at' => now()],

        // Food & Pharmacy
        ['name' => 'Bottles', 'short_name' => 'BTL', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Can', 'short_name' => 'CAN', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Trays', 'short_name' => 'TRAY', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Sachet', 'short_name' => 'SACHET', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Tablets', 'short_name' => 'TAB', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Capsules', 'short_name' => 'CAP', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Vial', 'short_name' => 'VIAL', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Ampoule', 'short_name' => 'AMP', 'created_at' => now(), 'updated_at' => now()],
        // ['name' => 'Strip', 'short_name' => 'STRIP', 'created_at' => now(), 'updated_at' => now()],
    ];
        DB::table('units')->insert($units);

        // 4. Suppliers
        $suppliers = [
            [
                'name' => 'Wholesale IT Solutions Ltd',
                'phone' => '+255712345678',
                'email' => 'info@wholesaleit.co.tz',
                'address' => 'Dar es Salaam, Tanzania',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'name' => 'Bakhresa Group',
            //     'phone' => '+255784111222',
            //     'email' => 'sales@bakhresa.com',
            //     'address' => 'Vingunguti, Dar es Salaam',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
        ];
        DB::table('suppliers')->insert($suppliers);

        // 5. Customers
        $customers = [
            [
                'name' => 'John Doe',
                'phone' => '+255655999888',
                'address' => 'Kinondoni, Dar es Salaam',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'name' => 'Ananilea George',
            //     'phone' => '+255767555444',
            //     'address' => 'Sinza, Dar es Salaam',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
        ];
        DB::table('customers')->insert($customers);

        // Warehouses
        $warehouses = [
            [
                'name' => 'Main Warehouse (Kariakoo)',
                'location' => 'Mtaa va Msimbazi, Kariakoo, Dar es Salaam',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sub-Warehouse (Mikocheni)',
                'location' => 'Mwai Kibaki Road, Mikocheni, Dar es Salaam',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Shop Warehouse (Mtama)',
                'location' => 'Mtama Road, From, Dar es Salaam',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];
        DB::table('warehouses')->insert($warehouses);

        // Users
        $users = [
            [
                'name' => 'Msimamizi Mkuu (Admin)',
                'email' => 'admin@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                // 'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Muuzaji (Cashier)',
                'email' => 'cashier@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                // 'role' => 'cashier',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];
        DB::table('users')->insert($users);


    }
}
