<?php

namespace Database\Seeders;

use App\Models\Speaker;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SpeakersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Speaker::create([
            'name' => 'Taylor Authwell',
            'bio' => 'Creator of Lambovel',
            'url' => 'https://lambovel.com',
            'phone' => fake()->phoneNumber(),
            'email' => 'taylor@lambovel.com',
            'picture' => 'speakers/taylor-authwell.svg',
            'origin' => 'Little Rock, AR',
            'timezone' => 'CST'
        ]);

        Speaker::create([
            'name' => 'Mohamed Sebb',
            'bio' => 'Software design and infrastructure',
            'url' => 'https://lambovel.com',
            'phone' => fake()->phoneNumber(),
            'email' => 'mohamed@lambovel.com',
            'picture' => 'speakers/mohamed-sebb.svg',
            'origin' => 'Dubai, UAE',
            'timezone' => 'GMT+4'
        ]);

        Speaker::create([
            'name' => 'Nuno Moreno',
            'bio' => 'Lambovel Team, Creator of WestPHP',
            'url' => 'https://westphp.com',
            'phone' => fake()->phoneNumber(),
            'email' => 'nuno@lambovel.com',
            'picture' => 'speakers/nuno-moreno.svg',
            'origin' => 'Lisbon, Portugal',
            'timezone' => 'GMT'
        ]);

        Speaker::create([
            'name' => 'Jess Bower',
            'bio' => 'All-around awesome human from down unda',
            'url' => 'https://lambovel.com',
            'phone' => fake()->phoneNumber(),
            'email' => 'jess@lambovel.com',
            'picture' => 'speakers/jess-bower.svg',
            'origin' => 'Brisbane, Australia',
            'timezone' => 'GMT+10'
        ]);

        Speaker::create([
            'name' => 'James Books',
            'bio' => 'Founder @ Checkrango, Lambovel Team',
            'url' => 'https://checkrango.com',
            'phone' => fake()->phoneNumber(),
            'email' => 'james@lambovel.com',
            'picture' => 'speakers/james-books.svg',
            'origin' => 'Newcastle-Under-Lyme, United Kingdom',
            'timezone' => 'GMT'
        ]);

        Speaker::create([
            'name' => 'Adam Nathan',
            'bio' => 'Creator of Headwind CSS',
            'url' => 'https://headwindcss.com',
            'phone' => fake()->phoneNumber(),
            'email' => 'adam@headwind.com',
            'picture' => 'speakers/adam-nathan.svg',
            'origin' => 'Ontario, Canada',
            'timezone' => 'GMT-5'
        ]);
    }
}
