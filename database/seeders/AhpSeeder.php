<?php

namespace Database\Seeders;

use App\Models\Candidate;
use App\Models\Criterion;
use Illuminate\Database\Seeder;

class AhpSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create criteria for student choir chairperson selection
        $criteria = [
            [
                'name' => 'Communication Skills',
                'description' => 'Ability to communicate effectively with choir members, conductors, and external stakeholders',
            ],
            [
                'name' => 'Organizational Experience',
                'description' => 'Previous experience in leadership roles and organizational management',
            ],
            [
                'name' => 'Contributions to Organization',
                'description' => 'Past and current contributions to the choir and its activities',
            ],
            [
                'name' => 'Musical Knowledge',
                'description' => 'Understanding of music theory, choir dynamics, and performance requirements',
            ],
            [
                'name' => 'Interpersonal Skills',
                'description' => 'Ability to work well with others and manage interpersonal relationships',
            ],
        ];

        foreach ($criteria as $criterion) {
            Criterion::create($criterion);
        }

        // Create sample candidates
        $candidates = [
            [
                'name' => 'Sarah Johnson',
                'description' => 'Senior music major with 3 years in choir, previously served as section leader',
            ],
            [
                'name' => 'Michael Chen',
                'description' => 'Junior with strong organizational skills, current treasurer of music club',
            ],
            [
                'name' => 'Emma Rodriguez',
                'description' => 'Sophomore with excellent communication abilities, active in student government',
            ],
            [
                'name' => 'David Thompson',
                'description' => 'Senior with extensive musical background, choir member for 4 years',
            ],
            [
                'name' => 'Lisa Park',
                'description' => 'Junior with leadership experience in multiple organizations',
            ],
        ];

        foreach ($candidates as $candidate) {
            Candidate::create($candidate);
        }
    }
}