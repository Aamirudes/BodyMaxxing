<?php

namespace App\Services;

use App\Models\Member;
use Illuminate\Support\Facades\Http;

class AiCoachService
{
    public function reply(Member $member, string $message, array $context = []): string
    {
        $apiKey = (string) config('gymbuds.gemini.api_key', '');
        $model = (string) config('gymbuds.gemini.model', 'gemini-2.5-flash');

        $mode = $member->isSolo() ? 'Home Workout (bodyweight/minimal gear)' : 'Gym Member';
        $streak = (int) $member->streak_current;
        $steps = (int) ($member->steps_today ?? 0);
        $summary = "User: {$member->name}, Mode: {$mode}, Streak: {$streak}d, Steps today: {$steps}.";
        if (! empty($context['extra'])) {
            $summary .= ' '.$context['extra'];
        }

        if ($apiKey !== '') {
            try {
                $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";
                $res = Http::timeout(20)->post($url, [
                    'systemInstruction' => [
                        'parts' => [[
                            'text' => "You are BodyMaxxing AI Coach — sharp, practical, encouraging Indian fitness & strength coach. Give concise, actionable advice (max 120 words) with exact numbers (kg, sets, reps, protein grams, budget ₹ swaps). Context: {$summary}",
                        ]],
                    ],
                    'contents' => [[
                        'role' => 'user',
                        'parts' => [['text' => $message]],
                    ]],
                    'generationConfig' => ['temperature' => 0.7, 'maxOutputTokens' => 280],
                ]);

                if ($res->successful()) {
                    $text = trim((string) data_get($res->json(), 'candidates.0.content.parts.0.text', ''));
                    if ($text !== '') {
                        return $text;
                    }
                }
            } catch (\Throwable) {
                // Fall through to deterministic coach response
            }
        }

        return $this->fallbackReply($member, $message);
    }

    private function fallbackReply(Member $member, string $message): string
    {
        $m = strtolower($message);

        if (str_contains($m, 'sore') || str_contains($m, 'pain') || str_contains($m, 'injur')) {
            return "Smart call listening to your body, {$member->name}! Swap heavy loading today for:\n• 10 min brisk walk + hip/shoulder mobility\n• 2×12 light pump sets (RPE 5–6) for blood flow\n• Hit 3.0 L+ water & full protein target for recovery\n• If sharp joint pain persists, rest that joint and swap to cables/machines next session.";
        }

        if (str_contains($m, 'plateau') || str_contains($m, 'bench') || str_contains($m, 'stuck') || str_contains($m, 'strength')) {
            return "Break that plateau using double progression:\n• Drop working weight by 5% for 1 week & own crisp 2-second pauses\n• Hit 3×8 → build to 3×10 → then jump +2.5 kg\n• Rest 150–180s on your main compound lift\n• Eat 35g protein + carbs 90 min pre-workout & sleep 7.5+ hrs.";
        }

        if (str_contains($m, '20 min') || str_contains($m, '25 min') || str_contains($m, 'busy') || str_contains($m, 'quick') || str_contains($m, 'short')) {
            return "25-Minute High-Density Session:\n• A1/A2 Superset (3 rounds, 60s rest): Main Press/Push × 10 + Row/Pull × 12\n• B1/B2 Superset (3 rounds, 45s rest): Squat/Lunge × 12 + Plank 45s\n• Finish with 2 min high-knees or incline walk.\nZero wasted time, keeps your {$member->streak_current}d streak alive!";
        }

        if (str_contains($m, 'diet') || str_contains($m, 'meal') || str_contains($m, 'protein') || str_contains($m, '₹') || str_contains($m, 'budget') || str_contains($m, 'paneer')) {
            return "High-Protein Budget Indian Combo (~₹60–90/meal):\n• Veg: 60g soya chunks (31g protein) + 2 rotis + 1 katori curd\n• Egg: 4 boiled eggs + 2 brown toast + fruit\n• Non-Veg: 150g chicken breast + 150g cooked rice + salad\nCheck the Smart Diet Planner in your Nutrition tab for 1-tap swaps & your weekly grocery list!";
        }

        if (str_contains($m, 'fat') || str_contains($m, 'cut') || str_contains($m, 'belly') || str_contains($m, 'weight loss')) {
            return "Fat-Loss Blueprint (keep muscle, lose fat):\n• Stay 350–450 kcal below maintenance\n• Hit 1.8g protein/kg bodyweight daily\n• Aim for 9,000–10,000 steps (sync in Health Sync Hub)\n• Lift heavy 3–5x/week — cardio assists, diet + lifting drive the cut.";
        }

        return "Coach game plan for {$member->name} ({$member->streak_current}d streak):\n• Log every working set — BodyMaxxing auto-calculates your next +2.5 kg overload target.\n• Hit 1.6–2.0g protein/kg & 3.0 L+ water today.\n• Ask me about soreness, plateaus, budget Indian meals, fat loss, or a 25-min busy-day workout!";
    }
}
