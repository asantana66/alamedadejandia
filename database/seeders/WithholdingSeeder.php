<?php

namespace Database\Seeders;

use App\Models\Withholding;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WithholdingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                "name" => 'Retención sobre Personas Físicas',
                "type" => 19.00
            ],
            [
                "name" => 'Retención sobre Personas Jurídicas',
                "type" => 5.00
            ],
        ];

        foreach($data as &$d)
        {
            $now = date('Y-m-d H:i:s');
            $d['created_at'] = $now;
            $d['updated_at'] = $now; // Carbon::now()->timestamp;
            $d['coefficient'] = $d['type'] / 100;
        }

        // dd($data);
        DB::transaction(function() use ($data) {
            Withholding::insert($data);
        });
    }
}
