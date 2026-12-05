<?php

namespace Database\Seeders;

use App\Models\Rank;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RankSeeder extends Seeder
{
    public function run(): void
    {
        $ranks = [
            ['name' => 'Comptroller General of Immigration', 'code' => 'CGI', 'level' => 1],
            ['name' => 'Deputy Comptroller General', 'code' => 'DCG', 'level' => 2],
            ['name' => 'Assistant Comptroller General', 'code' => 'ACG', 'level' => 3],
            ['name' => 'Comptroller of Immigration', 'code' => 'CIS', 'level' => 4],
            ['name' => 'Deputy Comptroller', 'code' => 'DCI', 'level' => 5],
            ['name' => 'Assistant Comptroller', 'code' => 'ACI', 'level' => 6],
            ['name' => 'Chief Superintendent of Immigration', 'code' => 'CSI', 'level' => 7],
            ['name' => 'Superintendent of Immigration', 'code' => 'SI', 'level' => 8],
            ['name' => 'Deputy Superintendent of Immigration', 'code' => 'DSI', 'level' => 9],
            ['name' => 'Assistant Superintendent of Immigration I', 'code' => 'ASI-I', 'level' => 10],
            ['name' => 'Assistant Superintendent of Immigration II', 'code' => 'ASI-II', 'level' => 11],
            ['name' => 'Senior Inspector of Immigration', 'code' => 'SII', 'level' => 12],
            ['name' => 'Inspector of Immigration', 'code' => 'II', 'level' => 13],
            ['name' => 'Assistant Inspector of Immigration', 'code' => 'AII', 'level' => 14],
            ['name' => 'Immigration Assistant I', 'code' => 'IA-I', 'level' => 15],
            ['name' => 'Immigration Assistant II', 'code' => 'IA-II', 'level' => 16],
            ['name' => 'Immigration Assistant III', 'code' => 'IA-III', 'level' => 17],
        ];

        foreach ($ranks as $r) {
            Rank::updateOrCreate(
                ['code' => $r['code']],
                [
                    'uuid' => (string) Str::uuid(),
                    'name' => $r['name'],
                    'level' => $r['level'],
                    'status' => 'active',
                ]
            );
        }
    }
}
