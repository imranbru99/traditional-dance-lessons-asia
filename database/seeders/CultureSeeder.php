<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Guqin'],
            [
                'title' => 'Guqin',
                'happened_on' => 'Scholar\'s zither',
                'place' => 'China',
                'summary' => 'A seven-string zither with a written repertoire. Playing it is a studied art, not background music for a shop.',
                'practice' => 'Name the piece and the player if you record a note. Do not upload a commercial recording.',
                'source' => 'Instrument history',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Jingju'],
            [
                'title' => 'Jingju',
                'happened_on' => 'Opera archive',
                'place' => 'Beijing and beyond',
                'summary' => 'Peking opera: sheng, dan, jing, chou. The painted face is a role, not a costume party.',
                'practice' => 'Archive the play, the role, and the company. Do not store a bootleg.',
                'source' => 'Opera reference',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Suzhou gardens'],
            [
                'title' => 'Suzhou gardens',
                'happened_on' => 'Open to visitors',
                'place' => 'Suzhou',
                'summary' => 'Scholar gardens such as the Humble Administrator\'s Garden. Paths are designed, not wild.',
                'practice' => 'Walk the published route. Do not pick the plants.',
                'source' => 'UNESCO World Heritage listing',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'West Lake'],
            [
                'title' => 'West Lake',
                'happened_on' => 'Hangzhou',
                'place' => 'Zhejiang',
                'summary' => 'The lake poems and the causeways are the heritage, not a single viewpoint.',
                'practice' => 'Credit the poet if you quote a line you have checked.',
                'source' => 'Public place',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'New Year greetings'],
            [
                'title' => 'New Year greetings',
                'happened_on' => 'The visit week',
                'place' => 'Chinese households',
                'summary' => 'Gong xi fa cai is a wish for the new year, not a demand.',
                'practice' => 'Elders sit. Younger people pour tea where that is the house custom.',
                'source' => 'Everyday custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'New Year phrase'],
            [
                'title' => 'New Year phrase',
                'happened_on' => '春节快乐',
                'place' => 'Mandarin',
                'summary' => 'Chūnjié kuàilè means Happy Spring Festival. 你好 is the ordinary hello.',
                'practice' => 'Tone marks matter. Do not teach a phrase you have not heard spoken.',
                'source' => 'Standard Mandarin',
            ]
        );
    }
}
