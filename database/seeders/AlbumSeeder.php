<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Album;

class AlbumSeeder extends Seeder
{
    public function run()
    {
        $albums = [
            [
                'title' => 'The Dark Side of the Moon',
                'artist' => 'Pink Floyd',
                'artist_russian' => 'Пинк Флойд',
                'cover_image' => 'cover_images/pink-floyd-dark-side.png',
                'description' => 'Легендарный альбом 1973 года',
                'release_date' => '01.03.1973', 
                'duration' => '42:50',
                'genre' => 'Progressive Rock',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Back in Black',
                'artist' => 'AC/DC',
                'artist_russian' => 'Эй-си/Ди-си',
                'cover_image' => 'cover_images/acdc-back-in-black.png',
                'description' => 'Один из самых продаваемых альбомов в истории',
                'release_date' => '25.07.1985',
                'duration' => '41:59',
                'genre' => 'Hard Rock',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Thriller',
                'artist' => 'Michael Jackson',
                'artist_russian' => 'Майкл Джексон',
                'cover_image' => 'cover_images/mj-thriller.png',
                'description' => 'Самый продаваемый альбом всех времен',
                'release_date' => '30.11.1982',
                'duration' => '42:19',
                'genre' => 'Pop',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Abbey Road',
                'artist' => 'The Beatles',
                'artist_russian' => 'Битлз',
                'cover_image' => 'cover_images/beatles-abbey-road.png',
                'description' => 'Последний записанный альбом The Beatles',
                'release_date' => '26.09.1969',
                'duration' => '47:23',
                'genre' => 'Rock',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Led Zeppelin IV',
                'artist' => 'Led Zeppelin',
                'artist_russian' => 'Лед Зеппелин',
                'cover_image' => 'cover_images/zeppelin-iv.png',
                'description' => 'Содержит знаменитую "Stairway to Heaven"',
                'release_date' => '08.11.1978',
                'duration' => '42:38',
                'genre' => 'Hard Rock',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($albums as $album) {
            Album::create($album);
        }
        
        echo "Добавлено " . count($albums) . " альбомов\n";
    }
}