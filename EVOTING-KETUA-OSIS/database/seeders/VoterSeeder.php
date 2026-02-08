<?php

namespace Database\Seeders;

use App\Models\Voter;
use Carbon\Traits\Timestamp;
use Nette\Utils\DateTime;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class VoterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Voter::create([
            'nis' => '25251',
            'name' => 'Eko Kuriyawan',
            'token' => Str::random(22),
            'is_voted' => 0,
        ]);
    }
}
