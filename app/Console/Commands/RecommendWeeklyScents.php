<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Models\{User, Notes, FragranceFamilies, Collections, WeeklyScentRecommendations};
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class RecommendWeeklyScents extends Command
{
    protected $signature = 'recommend:weekly-scents';
    protected $description = 'Generate weekly scent recommendations for all users.';

    public function handle()
    {
        $weekNumber = now()->weekOfYear;

        // Get all users
        $allUsers = User::all();
        $finalOutput = [];

        foreach ($allUsers as $user) {
            // Check if user already has this week's recommendation
            $existing = WeeklyScentRecommendations::where('user_id', $user->id)
                ->where('week_number', $weekNumber)
                ->first();

            if (!$existing) {
                // Get user collections, applying the filter for 'like_dislike'
                $collections = Collections::where('user_id', $user->id)
                    ->where('like_dislike', 1) // Only include liked collections for AI consideration
                    ->get();

                // If there are no liked collections, skip this user
                if ($collections->isEmpty()) {
                    continue;
                }

                // Build user collection summary
                $userSummary = $collections->map(function ($c) {
                    // Get notes data
                    $notes = Notes::whereIn('id', json_decode($c->notes))
                        ->get()
                        ->map(function ($note) {
                            return [
                                'id' => $note->id,
                                'name' => $note->name,
                                'image' => $note->image,
                                'created_at' => $note->created_at,
                            ];
                        });

                    // Get fragrance family data
                    $fragranceFamily = FragranceFamilies::find($c->fragrance_family);

                    return [
                        'perfume_name' => $c->perfume_name,
                        'brand' => $c->brand,
                        'fragrance_family' => [
                            'id' => $fragranceFamily->id,
                            'name' => $fragranceFamily->name,
                            'created_at' => $fragranceFamily->created_at,
                        ],
                        'notes' => $notes,
                        'rating' => $c->rating,
                    ];
                });

                // Build AI prompt
                $userCollectionSummary = $userSummary->map(function ($item) {
                    $notesNames = implode(', ', $item['notes']->pluck('name')->toArray());
                    return "{$item['perfume_name']} by {$item['brand']}, family: {$item['fragrance_family']['name']}, notes: {$notesNames}, rating: {$item['rating']}";
                })->implode('; ');

                $prompt = "User's collection: {$userCollectionSummary}. Recommend up to 7 scents ONLY from the user's collection based on similarity or complementarity.";

                // Call OpenAI (using user collection data only)
                $apiKey = env('OPENAI_API_KEY');
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type' => 'application/json',
                ])->post('https://api.openai.com/v1/chat/completions', [
                    'model' => 'gpt-4',
                    'messages' => [
                        ['role' => 'user', 'content' => $prompt],
                    ],
                ]);

                $content = $response->json('choices.0.message.content');

                // Match response scents to real ones (based on user collections)
                $matchedScentIds = [];
                // Re-fetch collections, now only including liked ones for matching
                $collectionsForMatching = Collections::where('user_id', $user->id)
                                                ->where('like_dislike', 1) // Match against only the liked ones
                                                ->get();

                foreach ($collectionsForMatching as $collection) {
                    if (str_contains($content, $collection->perfume_name) && str_contains($content, $collection->brand)) {
                        $matchedScentIds[] = $collection->id;
                    }
                }

                // Limit to 7 scents if more than 7 are matched
                $matchedScentIds = array_slice($matchedScentIds, 0, 7);

                // Store recommendation
                WeeklyScentRecommendations::create([
                    'user_id' => $user->id,
                    'week_number' => $weekNumber,
                    'recommended_collection_ids' => json_encode($matchedScentIds),
                ]);
            }
        }

        $this->info('Weekly scent recommendations generated for all users.');
    }
}