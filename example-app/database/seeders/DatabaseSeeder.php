<?php

namespace Database\Seeders;

use App\Enums\ComputerType;
use App\Enums\ReservationStatus;
use App\Models\Computer;
use App\Models\Customer;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $computers = collect();

        // 1. Seed 30 unit komputer (10 REGULAR, 10 VIP, 10 GAMING)
        for ($i = 1; $i <= 30; $i++) {
            $num = str_pad((string) $i, 2, '0', STR_PAD_LEFT);

            if ($i <= 10) {
                $type = ComputerType::REGULAR->value;
                $code = "PC-{$num}";
                $name = "Regular Station {$num}";
                $hourlyRate = 5000;
            } elseif ($i <= 20) {
                $type = ComputerType::VIP->value;
                $code = "VIP-{$num}";
                $name = "VIP Station {$num}";
                $hourlyRate = 8000;
            } else {
                $type = ComputerType::GAMING->value;
                $code = "GMG-{$num}";
                $name = "Gaming Station {$num}";
                $hourlyRate = 12000;
            }

            $computer = Computer::query()->updateOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'type' => $type,
                    'hourly_rate' => $hourlyRate,
                    'is_available' => true,
                ]
            );

            $computers->push($computer);
        }

        // 2. Seed 30 pelanggan
        $customers = collect();
        $names = [
            'Budi Santoso', 'Siti Aminah', 'Andi Wijaya', 'Rina Kartika', 'Dimas Pratama',
            'Nadia Putri', 'Fajar Ramadhan', 'Dewi Lestari', 'Bagus Setiawan', 'Ayu Wulandari',
            'Rizky Hidayat', 'Tari Maharani', 'Hendra Saputra', 'Maya Anggraini', 'Galih Permana',
            'Citra Kusuma', 'Yusuf Hakim', 'Intan Permata', 'Kevin Ardiansyah', 'Larasati Nova',
            'Fikri Maulana', 'Salma Zahra', 'Reza Pahlevi', 'Dina Mariana', 'Ilham Akbar',
            'Putri Amelia', 'Aditya Nugroho', 'Salsa Sabila', 'Wahyu Hidayatullah', 'Nabila Rahma',
        ];

        for ($i = 0; $i < 30; $i++) {
            $phone = '0812' . str_pad((string) (10000000 + $i), 8, '0', STR_PAD_LEFT);

            $customer = Customer::query()->updateOrCreate(
                ['phone' => $phone],
                [
                    'name' => $names[$i] ?? ('Pelanggan ' . ($i + 1)),
                    'is_member' => $i % 2 === 1,
                    'balance' => 100000 + ($i * 5000),
                ]
            );

            $customers->push($customer);
        }

        // 3. Seed 30 reservasi
        $pricingTypes = ['HOURLY', 'PACKAGE', 'MEMBER'];
        $statuses = [
            ReservationStatus::COMPLETED->value,
            ReservationStatus::CONFIRMED->value,
            ReservationStatus::CANCELLED->value,
        ];

        for ($i = 0; $i < 30; $i++) {
            $customer = $customers[$i % $customers->count()];
            $computer = $computers[$i % $computers->count()];
            $pricingType = $pricingTypes[$i % count($pricingTypes)];
            $status = $statuses[$i % count($statuses)];

            $durationHours = ($i % 4) + 1; // 1 sampai 4 jam
            $startTime = Carbon::now()->subDays(10 - ($i % 10))->setTime(9 + ($i % 8), 0, 0);
            $endTime = (clone $startTime)->addHours($durationHours);

            $subtotal = (int) $computer->hourly_rate * $durationHours;
            $totalPrice = match ($pricingType) {
                'MEMBER' => (int) round($subtotal * 0.85),
                'PACKAGE' => (int) round($subtotal * 0.90),
                default => $subtotal,
            };

            Reservation::query()->create([
                'customer_id' => $customer->id,
                'computer_id' => $computer->id,
                'start_time' => $startTime->toDateTimeString(),
                'end_time' => $endTime->toDateTimeString(),
                'pricing_type' => $pricingType,
                'total_price' => $totalPrice,
                'status' => $status,
            ]);

            if ($status === ReservationStatus::CONFIRMED->value) {
                $computer->is_available = false;
                $computer->save();
            }
        }
    }
}