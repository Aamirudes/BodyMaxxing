<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class FoodPlateScannerService
{
    public function scan(string $base64Image, string $mimeType = 'image/jpeg'): array
    {
        $apiKey = trim((string) config('gymbuds.gemini.api_key', ''));
        if ($apiKey === '') {
            throw new RuntimeException('GEMINI_API_KEY is not configured on the server.', 503);
        }

        $model = trim((string) config('gymbuds.gemini.model', 'gemini-2.5-flash')) ?: 'gemini-2.5-flash';
        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

        // Strip data URL prefix if accidentally included
        if (str_contains($base64Image, ',')) {
            $base64Image = substr($base64Image, strpos($base64Image, ',') + 1);
        }
        $base64Image = preg_replace('/\s+/', '', $base64Image);

        $prompt = <<<'PROMPT'
You are an expert Indian & international nutritionist analyzing a meal photo.
Identify every distinct food item visible on the plate/table (e.g., Indian thalis, rotis/chapatis, parathas, naan, dal, rajma, chole, paneer dishes, sabzis, steamed rice, pulao, biryani, dosa, idli, poha, upma, curd/raita, salads, street food, sweets, chutneys, as well as international meals like burgers, pasta, bowls, eggs, chicken, etc.).

Rules:
- Use realistic Indian household serving sizes (1 standard katori ≈ 150 ml, 1 medium wheat roti ≈ 35–40 g, 1 bowl rice ≈ 150–180 g cooked).
- Account for typical hidden cooking oils, tadka, butter, or ghee used in Indian preparation.
- Return accurate estimates for calories, protein_g, carbs_g, fat_g, and fiber_g per detected item.
- Provide a short, friendly portion_label such as "2 medium rotis", "1 katori dal tadka", or "1 plate steamed rice".
- If no food is clearly visible, return an empty items array and zeros for totals.
PROMPT;

        $schema = [
            'type' => 'OBJECT',
            'properties' => [
                'items' => [
                    'type' => 'ARRAY',
                    'items' => [
                        'type' => 'OBJECT',
                        'properties' => [
                            'name' => ['type' => 'STRING'],
                            'portion_label' => ['type' => 'STRING'],
                            'estimated_grams' => ['type' => 'NUMBER'],
                            'calories' => ['type' => 'NUMBER'],
                            'protein_g' => ['type' => 'NUMBER'],
                            'carbs_g' => ['type' => 'NUMBER'],
                            'fat_g' => ['type' => 'NUMBER'],
                            'fiber_g' => ['type' => 'NUMBER'],
                        ],
                        'required' => ['name', 'portion_label', 'estimated_grams', 'calories', 'protein_g', 'carbs_g', 'fat_g', 'fiber_g'],
                    ],
                ],
                'total_calories' => ['type' => 'NUMBER'],
                'total_protein_g' => ['type' => 'NUMBER'],
                'total_carbs_g' => ['type' => 'NUMBER'],
                'total_fat_g' => ['type' => 'NUMBER'],
            ],
            'required' => ['items', 'total_calories', 'total_protein_g', 'total_carbs_g', 'total_fat_g'],
        ];

        $response = Http::timeout((int) config('gymbuds.gemini.timeout', 45))
            ->withHeaders([
                'x-goog-api-key' => $apiKey,
                'Content-Type' => 'application/json',
            ])
            ->post($endpoint, [
                'contents' => [[
                    'parts' => [
                        ['text' => $prompt],
                        [
                            'inlineData' => [
                                'mimeType' => $mimeType,
                                'data' => $base64Image,
                            ],
                        ],
                    ],
                ]],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                    'responseSchema' => $schema,
                    'temperature' => 0.2,
                ],
            ]);

        if ($response->status() === 429) {
            throw new RuntimeException('AI scanner free API rate limit reached (429). Please wait a minute and try again.', 429);
        }

        if ($response->status() === 401 || $response->status() === 403) {
            throw new RuntimeException('Gemini API key was rejected. Please verify GEMINI_API_KEY in server settings.', 502);
        }

        if (! $response->successful()) {
            $errMsg = $response->json('error.message') ?? 'Unable to analyze meal photo right now.';
            throw new RuntimeException("AI scan failed: {$errMsg}", 502);
        }

        $rawText = (string) ($response->json('candidates.0.content.parts.0.text') ?? '');
        $parsed = json_decode($rawText, true);

        if (! is_array($parsed) || ! isset($parsed['items']) || ! is_array($parsed['items'])) {
            throw new RuntimeException('AI returned an unexpected format. Please retry with a clearer photo.', 502);
        }

        $cleanItems = [];
        $totalCal = 0.0;
        $totalP = 0.0;
        $totalC = 0.0;
        $totalF = 0.0;

        foreach ($parsed['items'] as $item) {
            $grams = max(1, (float) ($item['estimated_grams'] ?? 100));
            $cal = max(0, (float) ($item['calories'] ?? 0));
            $p = max(0, (float) ($item['protein_g'] ?? 0));
            $c = max(0, (float) ($item['carbs_g'] ?? 0));
            $f = max(0, (float) ($item['fat_g'] ?? 0));
            $fib = max(0, (float) ($item['fiber_g'] ?? 0));

            $cleanItems[] = [
                'name' => trim((string) ($item['name'] ?? 'Food item')),
                'portion_label' => trim((string) ($item['portion_label'] ?? round($grams).' g')),
                'estimated_grams' => round($grams, 1),
                'calories' => round($cal, 1),
                'protein_g' => round($p, 1),
                'carbs_g' => round($c, 1),
                'fat_g' => round($f, 1),
                'fiber_g' => round($fib, 1),
            ];

            $totalCal += $cal;
            $totalP += $p;
            $totalC += $c;
            $totalF += $f;
        }

        return [
            'items' => $cleanItems,
            'total_calories' => round($totalCal, 1),
            'total_protein_g' => round($totalP, 1),
            'total_carbs_g' => round($totalC, 1),
            'total_fat_g' => round($totalF, 1),
        ];
    }
}
