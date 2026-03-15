<?php

declare(strict_types=1);

namespace Database\Seeders\v1;

use App\Models\Faq;
use Illuminate\Database\Seeder;

final class FaqSeeder extends Seeder
{
    public function run(): void
    {
        // Create 10 FAQs
        for ($i = 1; $i <= 10; $i++) {
            Faq::create([
                'question' => "Sample FAQ question {$i}?",
                'answer' => "This is the sample answer for FAQ {$i}.",
                'is_active' => true,
                'is_default' => 1 === $i,
                'sort_order' => $i,
            ]);
        }
    }
}
