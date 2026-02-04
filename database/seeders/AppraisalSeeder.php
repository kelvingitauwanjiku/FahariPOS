<?php

namespace Database\Seeders;

use App\Models\Appraisal;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class AppraisalSeeder extends Seeder
{
    public function run(): void
    {
        $staffs = Staff::all();
        $manager = User::first(); // Assuming at least one user exists to be the reviewer

        if ($staffs->isEmpty() || !$manager) {
            return;
        }

        foreach ($staffs as $staff) {
            // Generate random but realistic scores
            $tech = rand(6, 10);
            $comm = rand(5, 9);
            $team = rand(7, 10);
            $reli = rand(6, 10);

            $finalScore = ($tech + $comm + $team + $reli) / 4;

            // Determine Label
            $label = 'Meets Expectations';
            if ($finalScore >= 9) $label = 'Outstanding';
            elseif ($finalScore >= 7.5) $label = 'Exceeds Expectations';

            Appraisal::create([
                'staff_id' => $staff->id,
                'reviewer_id' => $manager->id,
                'review_date' => Carbon::now()->subMonths(rand(1, 6)),
                'period' => 'Annual Review 2025',
                'technical_skill' => $tech,
                'communication' => $comm,
                'teamwork' => $team,
                'reliability' => $reli,
                'achievements' => 'Successfully led the Q1 project implementation and improved team documentation.',
                'areas_for_improvement' => 'Could focus more on proactive communication during high-pressure deadlines.',
                'final_score' => $finalScore,
                'rating_label' => $label,
            ]);
        }
    }
}
