<?php

namespace Database\Seeders;

use App\Models\Candidate;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CandidateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Candidate::create([
            'candidate_number' => 1,
            'name' => 'Rifal',
            'vision' => "Memajukan Sekolah",
            'mission' => 'Memajukan Sekolah',
            'total_votes' => 20
            
        ]);
    }
}
