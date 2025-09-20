<?php

namespace Database\Seeders;

use App\Models\Speaker;
use App\Models\Talk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TalksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Talk::create([
            'name' => 'Introducing Lambovel Storm',
            'description' => 'The brand new storm-tracker platform built for Lambovel',
            'notes' => 'Velit excepteur exercitation Lorem veniam consequat proident labore exercitation nisi culpa amet. Duis aliqua occaecat eu et consequat pariatur officia fugiat. Enim consectetur reprehenderit reprehenderit eu culpa deserunt nostrud exercitation irure excepteur commodo. Esse veniam duis ut in mollit do commodo duis reprehenderit enim amet. Ut proident eu commodo elit irure excepteur veniam Lorem ullamco Lorem amet duis. Do fugiat dolor in ipsum.

Nisi duis Lorem enim deserunt anim dolore adipisicing ea ad veniam minim commodo aliqua ullamco. Mollit nisi ea consequat laborum sunt. Anim commodo sit qui nulla nisi nulla non duis. Lorem aute aliqua ullamco adipisicing. Ad consectetur laborum commodo consequat exercitation adipisicing eiusmod Lorem Lorem non eu. Sunt dolor velit ipsum magna esse anim consequat dolor pariatur laboris id elit proident.',
            'speaker_id' => Speaker::where('name', 'Taylor Authwell')->first()->id,
            'starts_at' => '2025-02-03 14:00',
            'ends_at' => '2025-02-03 15:30',
        ]);

        Talk::create([
            'name' => 'WestPHP v5: Stormy Winter',
            'description' => 'A wild new release for the popular testing library',
            'notes' => 'Velit excepteur exercitation Lorem veniam consequat proident labore exercitation nisi culpa amet. Duis aliqua occaecat eu et consequat pariatur officia fugiat. Enim consectetur reprehenderit reprehenderit eu culpa deserunt nostrud exercitation irure excepteur commodo. Esse veniam duis ut in mollit do commodo duis reprehenderit enim amet. Ut proident eu commodo elit irure excepteur veniam Lorem ullamco Lorem amet duis. Do fugiat dolor in ipsum.

Nisi duis Lorem enim deserunt anim dolore adipisicing ea ad veniam minim commodo aliqua ullamco. Mollit nisi ea consequat laborum sunt. Anim commodo sit qui nulla nisi nulla non duis. Lorem aute aliqua ullamco adipisicing. Ad consectetur laborum commodo consequat exercitation adipisicing eiusmod Lorem Lorem non eu. Sunt dolor velit ipsum magna esse anim consequat dolor pariatur laboris id elit proident.',
            'speaker_id' => Speaker::where('name', 'Nuno Moreno')->first()->id,
            'starts_at' => '2025-02-03 09:00',
            'ends_at' => '2025-02-03 10:00',
        ]);

        Talk::create([
            'name' => 'Doing More with Less',
            'description' => 'Forget CSS. Do Less instead.',
            'notes' => 'Nisi duis Lorem enim deserunt anim dolore adipisicing ea ad veniam minim commodo aliqua ullamco. Mollit nisi ea consequat laborum sunt. Anim commodo sit qui nulla nisi nulla non duis. Lorem aute aliqua ullamco adipisicing. Ad consectetur laborum commodo consequat exercitation adipisicing eiusmod Lorem Lorem non eu. Sunt dolor velit ipsum magna esse anim consequat dolor pariatur laboris id elit proident.',
            'speaker_id' => Speaker::where('name', 'Adam Nathan')->first()->id,
            'starts_at' => '2025-02-03 10:00',
            'ends_at' => '2025-02-03 11:00',
        ]);
    }
}
