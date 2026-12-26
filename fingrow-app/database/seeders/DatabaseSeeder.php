<?php

namespace Database\Seeders;

use App\Models\Lesson;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $lessons = [
            ['emergency-fund', 'Build an emergency fund', 'Learn how much to save and where to keep it safe.',
                ['Why it matters' => 'Money kept aside for surprises, like a medical bill or losing your job, stops you from borrowing when something unexpected happens.',
                 'How much to save' => 'A common goal is 3 to 6 months of essential expenses. Start small: saving a little each month builds the habit.',
                 'Where to keep it' => 'Keep it somewhere safe that you can reach quickly, separate from your spending money.'],
                'Your essential expenses are 8,000 EGP a month. What is a 3-month target?',
                [['12,000 EGP', false, 'Not quite. 3 × 8,000 = 24,000 EGP.'], ['24,000 EGP', true, 'Correct! 3 × 8,000 = 24,000 EGP.']]],
            ['manage-debt', 'Manage debt', 'Understand interest and pay off what you owe faster.',
                ['What interest does' => 'Interest is the cost of borrowing. The higher the rate, the more you pay over time, even if the monthly payment looks small.',
                 'Which debt to pay first' => 'Pay the highest interest rate first, while keeping up minimum payments on everything else.'],
                'You have a credit card at 25% and a loan at 5%. Which do you pay off first?',
                [['The loan at 5%', false, 'Not quite. The 25% card costs more for each pound owed.'], ['The card at 25%', true, 'Correct! The highest rate costs you the most.']]],
            ['start-investing', 'Start investing', 'See how compound interest can grow small savings over time.',
                ['Compound growth' => 'You earn returns on your savings and also on earlier returns, so time matters.',
                 'Risk' => 'Returns are never guaranteed. Investments can lose value, so build your emergency fund first.'],
                'You invest 1,000 EGP at 10% a year. What do you have after 2 years?',
                [['1,200 EGP', false, 'Not quite. The second year also earns on the first 100 EGP.'], ['1,210 EGP', true, 'Correct! 1,000 × 1.1 × 1.1 = 1,210 EGP.']]],
        ];

        foreach ($lessons as [$slug, $title, $summary, $sections, $question, $options]) {
            Lesson::updateOrCreate(compact('slug'), compact('title', 'summary', 'sections', 'question', 'options'));
        }
    }
}
