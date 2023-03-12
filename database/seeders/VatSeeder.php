<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\Vat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class VatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                "name" => 'IGIC 0%',
                "type" => 0.00
            ],
            [
                "name" => 'IGIC REDUCIDO',
                "type" => 3.00
            ],
            [
                "name" => 'IGIC GENERAL',
                "type" => 7.00
            ],
            [
                "name" => 'IGIC INCREMENTADO',
                "type" => 13.5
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
            Vat::insert($data);
        });
    }
}
