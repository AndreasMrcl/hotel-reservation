<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [];

        // Deluxe King - Lantai 3-6 (85 unit)
        $counter = 1;
        for ($lantai = 3; $lantai <= 6; $lantai++) {
            $jumlah = ($lantai <= 5) ? 22 : 19;

            for ($i = 1; $i <= $jumlah; $i++) {
                $rooms[] = [
                    'nomor_kamar' => $lantai . str_pad($i, 2, '0', STR_PAD_LEFT),
                    'tipe_kamar' => 'Deluxe King',
                    'harga_per_malam' => 750000,
                    'status' => 'available',
                    'lantai' => $lantai,
                ];
                $counter++;
                if ($counter > 85) break 2;
            }
        }

        // Deluxe Twin - Lantai 7-9 (57 unit)
        $counter = 1;
        for ($lantai = 7; $lantai <= 9; $lantai++) {
            $jumlah = 19;

            for ($i = 1; $i <= $jumlah; $i++) {
                $rooms[] = [
                    'nomor_kamar' => $lantai . str_pad($i, 2, '0', STR_PAD_LEFT),
                    'tipe_kamar' => 'Deluxe Twin',
                    'harga_per_malam' => 750000,
                    'status' => 'available',
                    'lantai' => $lantai,
                ];
                $counter++;
                if ($counter > 57) break 2;
            }
        }

        // Suite - Lantai 10 (10 unit)
        for ($i = 1; $i <= 10; $i++) {
            $rooms[] = [
                'nomor_kamar' => '10' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'tipe_kamar' => 'Suite',
                'harga_per_malam' => 1500000,
                'status' => 'available',
                'lantai' => 10,
            ];
        }

        // Superior - Lantai 11 (12 unit)
        for ($i = 1; $i <= 12; $i++) {
            $rooms[] = [
                'nomor_kamar' => '11' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'tipe_kamar' => 'Superior',
                'harga_per_malam' => 900000,
                'status' => 'available',
                'lantai' => 11,
            ];
        }

        foreach ($rooms as $room) {
            Room::firstOrCreate(
                ['nomor_kamar' => $room['nomor_kamar']],
                $room
            );
        }
    }
}
