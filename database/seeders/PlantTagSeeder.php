<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlantTagSeeder extends Seeder
{
    public function run(): void
    {
        $plantTags = [
            'Мелисса' => [
                ['name' => 'Лимонный аромат', 'category' => 'эффекты'],
                ['name' => 'Для чая', 'category' => 'возможные применения'],
            ],
            'Мелисса Ауреа' => [
                ['name' => 'Лимонный аромат', 'category' => 'эффекты'],
                ['name' => 'Декоративная форма', 'category' => 'возможные применения'],
            ],
            'Мелисса Вариегата' => [
                ['name' => 'Пестролистная форма', 'category' => 'возможные применения'],
            ],
            'Мелисса компактная' => [
                ['name' => 'Выращивание в контейнере', 'category' => 'возможные применения'],
            ],
            'Тысячелистник' => [
                ['name' => 'Сбор в начале цветения', 'category' => 'возможные применения'],
            ],
            'Крапива' => [
                ['name' => 'Отвар из листьев', 'category' => 'возможные применения'],
                ['name' => 'Сбор для травяных смесей', 'category' => 'возможные применения'],
            ],
            'Календула' => [
                ['name' => 'Сушка корзинок после сбора', 'category' => 'возможные применения'],
            ],
            'Чабрец' => [
                ['name' => 'Для настоя', 'category' => 'возможные применения'],
            ],
            'Шалфей' => [
                ['name' => 'Пряный вкус', 'category' => 'эффекты'],
            ],
            'Зверобой' => [
                ['name' => 'Сбор верхушек во время цветения', 'category' => 'возможные применения'],
            ],
            'Мята' => [
                ['name' => 'Для чая и травяных сборов', 'category' => 'возможные применения'],
            ],
            'Ромашка' => [
                ['name' => 'Без выраженной горечи', 'category' => 'эффекты'],
                ['name' => 'Сушка цветков в тени', 'category' => 'возможные применения'],
            ],
            'Полынь' => [
                ['name' => 'Горький вкус', 'category' => 'эффекты'],
                ['name' => 'Листья и верхушки для сбора', 'category' => 'возможные применения'],
            ],
        ];

        foreach ($plantTags as $plantName => $tags) {
            $plantId = DB::table('plant')->where('name', $plantName)->value('id');

            if (! $plantId) {
                continue;
            }

            foreach ($tags as $tag) {
                DB::table('tag')->insertOrIgnore($tag);
                $tagId = DB::table('tag')
                    ->where('name', $tag['name'])
                    ->where('category', $tag['category'])
                    ->value('id');

                DB::table('plant_tag')->insertOrIgnore([
                    'plant_id' => $plantId,
                    'tag_id' => $tagId,
                ]);
            }
        }
    }
}
