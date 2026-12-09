<?php


namespace Database\Seeders;

use App\Enums\ComputerType;
use App\Models\Computer;
use App\Models\Customer;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Customer::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Budi Santoso',
                'phone' => '081234567890',
                'is_member' => false,
                'balance' => 100000,
            ]
        );

        Customer::updateOrCreate(
            ['id' => 2],
            [
                'name' => 'Siti Aminah',
                'phone' => '082345678901',
                'is_member' => true,
                'balance' => 150000,
            ]
        );

        $computers = [
            ['code' => 'PC-01',  'name' => 'Regular Station 01', 'type' => ComputerType::REGULAR->value, 'hourly_rate' => 5000],
            ['code' => 'PC-02',  'name' => 'Regular Station 02', 'type' => ComputerType::REGULAR->value, 'hourly_rate' => 5000],
            ['code' => 'PC-03',  'name' => 'Regular Station 03', 'type' => ComputerType::REGULAR->value, 'hourly_rate' => 5000],
            ['code' => 'PC-04',  'name' => 'Regular Station 04', 'type' => ComputerType::REGULAR->value, 'hourly_rate' => 5000],
            ['code' => 'VIP-05', 'name' => 'VIP Station 05',     'type' => ComputerType::VIP->value,     'hourly_rate' => 8000],
            ['code' => 'VIP-06', 'name' => 'VIP Station 06',     'type' => ComputerType::VIP->value,     'hourly_rate' => 8000],
            ['code' => 'VIP-07', 'name' => 'VIP Station 07',     'type' => ComputerType::VIP->value,     'hourly_rate' => 8000],
            ['code' => 'GMG-08', 'name' => 'Gaming Station 08',  'type' => ComputerType::GAMING->value,  'hourly_rate' => 12000],
            ['code' => 'GMG-09', 'name' => 'Gaming Station 09',  'type' => ComputerType::GAMING->value,  'hourly_rate' => 12000],
            ['code' => 'GMG-10', 'name' => 'Gaming Station 10',  'type' => ComputerType::GAMING->value,  'hourly_rate' => 12000],
        ];

        foreach ($computers as $pc) {
            Computer::updateOrCreate(
                ['code' => $pc['code']],
                [
                    'name' => $pc['name'],
                    'type' => $pc['type'],
                    'hourly_rate' => $pc['hourly_rate'],
                    'is_available' => true,
                ]
            );
        }
    }
}