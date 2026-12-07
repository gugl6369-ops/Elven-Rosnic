<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PearTeaSeeder extends Seeder
{
    public function run(): void
    {
        $plants = DB::table('plant')->whereIn('name', ['Полынь', 'Мята', 'Мелисса'])->pluck('id', 'name');
        $ingredients = [
            ['name' => 'Груша', 'amount' => '1 шт.'],
            ['name' => 'Полынь', 'amount' => '2 ветки', 'plant_id' => $plants['Полынь']],
            ['name' => 'Мята', 'amount' => '2 листа', 'plant_id' => $plants['Мята']],
            ['name' => 'Мелисса', 'amount' => '2 листа', 'plant_id' => $plants['Мелисса']],
        ];
        $recipe = [
            'additional' => 'Нежный ароматный и согревающий чай для уютных моментов и душевного тепла!',
            'description' => 'Грушевый чай с травами и мягким пряным ароматом.',
            'advice' => 'Для более насыщенного вкуса можно добавить имбирь или несколько гвоздик.',
            'recipe' => implode("\n", [
                'Грушу вымойте, удалите сердцевину и нарежьте тонкими дольками (кожуру можно оставить).',
                'Положите грушу и травы в чайник, залейте горячей водой (не кипятком, около 90 °C).',
                'Накройте крышкой и дайте настояться 10–15 минут.',
                'Перемешайте и наслаждайтесь ароматным грушевым чаем!',
            ]),
            'healthy' => 'Груша богата клетчаткой и витаминами C и K, помогает укреплять иммунитет и поддерживает здоровье сердца.',
            'image_url' => '/storage/recipes/pear-tea.png',
            'ingredients' => json_encode($ingredients, JSON_UNESCAPED_UNICODE),
        ];

        DB::table('recipe')->updateOrInsert(['name' => 'Грушевый чай'], $recipe);
        $recipeId = DB::table('recipe')->where('name', 'Грушевый чай')->value('id');
        DB::table('recipe_plant')->where('recipe_id', $recipeId)->delete();
        DB::table('recipe_plant')->insert($plants->map(fn ($id) => ['recipe_id' => $recipeId, 'plant_id' => $id])->values()->all());
    }
}
