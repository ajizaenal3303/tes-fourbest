<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Rute>
 */
class RuteFactory extends Factory
{
    protected $model = \App\Models\Rute::class;

    public function definition()
    {
        return [
            'asal' => $this->faker->city(),
            'tujuan' => $this->faker->city(),
        ];
    }
}
