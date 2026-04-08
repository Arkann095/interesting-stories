<?php

namespace Database\Factories;

use App\Models\Story;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Tag;

/**
 * @extends Factory<Story>
 */
class StoryFactory extends Factory
{
    protected $model = Story::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'content' => fake()->paragraphs(3, true),
            'status' => fake()->randomElement(['pending', 'approved', 'rejected']),
            'user_id' => User::factory(),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Story $story) {

            $tags = Tag::all();
            
            if ($tags->isEmpty()) {
                $tags = Tag::factory(5)->create();
            }
            
            $story->tags()->attach(
                $tags->random(rand(1, 3))->pluck('id')->toArray()
            );
        });

    }
}
