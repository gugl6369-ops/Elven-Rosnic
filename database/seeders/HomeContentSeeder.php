<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HomeContentSeeder extends Seeder
{
    public function run(): void
    {
        $genera = [
            ['name' => 'Полынь', 'subname' => 'Artemisia'],
            ['name' => 'Ромашка', 'subname' => 'Matricaria'],
            ['name' => 'Мята', 'subname' => 'Mentha'],
            ['name' => 'Зверобой', 'subname' => 'Hypericum'],
            ['name' => 'Шалфей', 'subname' => 'Salvia'],
            ['name' => 'Чабрец', 'subname' => 'Thymus'],
            ['name' => 'Календула', 'subname' => 'Calendula'],
            ['name' => 'Крапива', 'subname' => 'Urtica'],
            ['name' => 'Тысячелистник', 'subname' => 'Achillea'],
            ['name' => 'Мелисса', 'subname' => 'Melissa'],
        ];

        $genusIds = [];

        foreach ($genera as $genus) {
            $id = DB::table('genus')->where('name', $genus['name'])->value('id');

            if (! $id) {
                $id = DB::table('genus')->insertGetId($genus);
            }

            $genusIds[$genus['name']] = $id;
        }

        $plants = [
            ['genus' => 'Мелисса', 'name' => 'Мелисса', 'height' => 70, 'watering_frequency' => 'умеренно', 'temp_min' => 12, 'temp_max' => 26, 'sunlight' => 'полутень', 'description' => 'Лимонный аромат, лист для чая.'],
            ['genus' => 'Тысячелистник', 'name' => 'Тысячелистник', 'height' => 60, 'watering_frequency' => 'редко', 'temp_min' => 8, 'temp_max' => 28, 'sunlight' => 'солнце', 'description' => 'Соцветия собирают в начале цветения.'],
            ['genus' => 'Крапива', 'name' => 'Крапива', 'height' => 120, 'watering_frequency' => 'часто', 'temp_min' => 10, 'temp_max' => 25, 'sunlight' => 'полутень', 'description' => 'Молодой лист идёт в отвар и сбор.'],
            ['genus' => 'Календула', 'name' => 'Календула', 'height' => 50, 'watering_frequency' => 'умеренно', 'temp_min' => 14, 'temp_max' => 27, 'sunlight' => 'солнце', 'description' => 'Корзинки сушат сразу после сбора.'],
            ['genus' => 'Чабрец', 'name' => 'Чабрец', 'height' => 25, 'watering_frequency' => 'редко', 'temp_min' => 10, 'temp_max' => 30, 'sunlight' => 'солнце', 'description' => 'Ползучий кустарничек для настоя.'],
            ['genus' => 'Шалфей', 'name' => 'Шалфей', 'height' => 55, 'watering_frequency' => 'умеренно', 'temp_min' => 12, 'temp_max' => 27, 'sunlight' => 'солнце', 'description' => 'Лист серебристый, вкус пряный.'],
            ['genus' => 'Зверобой', 'name' => 'Зверобой', 'height' => 80, 'watering_frequency' => 'умеренно', 'temp_min' => 10, 'temp_max' => 26, 'sunlight' => 'солнце', 'description' => 'Верхушки срезают в цвету.'],
            ['genus' => 'Мята', 'name' => 'Мята', 'height' => 45, 'watering_frequency' => 'часто', 'temp_min' => 12, 'temp_max' => 24, 'sunlight' => 'полутень', 'description' => 'Свежий лист для чая и сбора.'],
            ['genus' => 'Ромашка', 'name' => 'Ромашка', 'height' => 40, 'watering_frequency' => 'умеренно', 'temp_min' => 12, 'temp_max' => 25, 'sunlight' => 'солнце', 'description' => 'Цветки без горечи, если сушить в тени.'],
            ['genus' => 'Полынь', 'name' => 'Полынь', 'height' => 90, 'watering_frequency' => 'редко', 'temp_min' => 8, 'temp_max' => 30, 'sunlight' => 'солнце', 'description' => 'Горькая трава, лист и верхушки.'],
        ];

        $plantIds = [];

        foreach ($plants as $plant) {
            $id = DB::table('plant')->where('name', $plant['name'])->value('id');

            if (! $id) {
                $id = DB::table('plant')->insertGetId([
                    'genus_id' => $genusIds[$plant['genus']],
                    'name' => $plant['name'],
                    'image_url' => '/image/meadow.svg',
                    'height' => $plant['height'],
                    'description' => $plant['description'],
                    'watering_frequency' => $plant['watering_frequency'],
                    'temp_max' => $plant['temp_max'],
                    'temp_min' => $plant['temp_min'],
                    'sunlight' => $plant['sunlight'],
                    'collection' => 'Лист и цветки',
                    'preparation' => 'Сушить в тени',
                    'storage' => 'Банка, сухо',
                    'readiness_check' => 'Ломается с хрустом',
                    'drying' => 'До ломкости',
                ]);
            }

            $plantIds[$plant['name']] = $id;
        }

        $recipes = [
            [
                'name' => 'Чай из полыни',
                'additional' => 'горький настой',
                'description' => 'Короткий настой из сухой полыни.',
                'advice' => 'Не держать дольше пяти минут.',
                'recipe' => '1 ч. л. сухой полыни залить стаканом воды 90 °C, настоять 5 минут, процедить.',
                'healthy' => 'Горький вкус бодрит, порция небольшая.',
                'plants' => ['Полынь'],
            ],
            [
                'name' => 'Настой ромашки',
                'additional' => 'мягкий цвет',
                'description' => 'Цветки ромашки без долгой варки.',
                'advice' => 'Пить тёплым.',
                'recipe' => '1 ст. л. цветков залить стаканом кипятка, накрыть на 15 минут, процедить.',
                'healthy' => 'Мягкий настой для вечернего чая.',
                'plants' => ['Ромашка'],
            ],
            [
                'name' => 'Мятный чай',
                'additional' => 'свежий лист',
                'description' => 'Лист мяты и немного мелиссы.',
                'advice' => 'Лист не кипятить.',
                'recipe' => 'Горсть свежей мяты и 2 листа мелиссы залить горячей водой, настоять 8 минут.',
                'healthy' => 'Прохладный вкус, можно пить охлаждённым.',
                'plants' => ['Мята', 'Мелисса'],
            ],
            [
                'name' => 'Сбор зверобоя',
                'additional' => 'верхушки',
                'description' => 'Зверобой с чабрецом.',
                'advice' => 'Хранить сбор в темноте.',
                'recipe' => 'Смешать 2 ч. л. зверобоя и 1 ч. л. чабреца, залить 250 мл кипятка, настоять 10 минут.',
                'healthy' => 'Пряный сбор, одна чашка в день.',
                'plants' => ['Зверобой', 'Чабрец'],
            ],
            [
                'name' => 'Отвар крапивы',
                'additional' => 'молодой лист',
                'description' => 'Короткий отвар молодой крапивы.',
                'advice' => 'Брать только верхние листья.',
                'recipe' => '2 ст. л. сухой крапивы залить 300 мл воды, прогреть 3 минуты, настоять 15 минут.',
                'healthy' => 'Насыщенный зелёный отвар.',
                'plants' => ['Крапива'],
            ],
        ];

        foreach ($recipes as $recipe) {
            $recipeId = DB::table('recipe')->where('name', $recipe['name'])->value('id');

            if (! $recipeId) {
                $recipeId = DB::table('recipe')->insertGetId([
                    'name' => $recipe['name'],
                    'additional' => $recipe['additional'],
                    'description' => $recipe['description'],
                    'advice' => $recipe['advice'],
                    'recipe' => $recipe['recipe'],
                    'healthy' => $recipe['healthy'],
                ]);
            }

            foreach ($recipe['plants'] as $plantName) {
                DB::table('recipe_plant')->insertOrIgnore([
                    'recipe_id' => $recipeId,
                    'plant_id' => $plantIds[$plantName],
                ]);
            }
        }

        $authorId = DB::table('user')->orderBy('id')->value('id');

        if (! $authorId) {
            return;
        }

        $stories = [
            'Сбор полыни',
            'Цветение ромашки',
            'Мята на лугу',
            'Зверобой в поле',
            'Шалфей после дождя',
            'Чабрец на склоне',
        ];

        foreach ($stories as $caption) {
            $exists = DB::table('story')->where('caption', $caption)->exists();

            if ($exists) {
                continue;
            }

            DB::table('story')->insert([
                'author_id' => $authorId,
                'media_url' => '/image/meadow.svg',
                'media_type' => 'image',
                'caption' => $caption,
                'link_url' => null,
                'active_from' => now()->subDay(),
                'active_until' => now()->addDays(14),
                'is_active' => true,
                'created_at' => now(),
            ]);
        }
    }
}
