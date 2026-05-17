<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Game;

class GameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Game::truncate();

        $games = [
            [
                'title' => 'ПЖ ЗАРЕГАЙ 2',
                'description' => 'Симулятор очікування коду підтвердження. Головний бос — лагаючий сайт та відсутність зв’язку.',
                'cover_image' => 'reg_game.jpg'
            ],
            [
                'title' => 'GTA Khmelnytskyi',
                'description' => 'Легендарний екшн: виживання на речовому ринку. Збери всі монети на 2-гу маршрутку до Озерної.',
                'cover_image' => 'gta_khm.jpg'
            ],
            [
                'title' => 'Курсова за ніч',
                'description' => 'Survival-horror. Бийся з дедлайном, помилками PHP та бажанням просто піти спати.',
                'cover_image' => 'lab_horror.jpg'
            ],
            [
                'title' => 'Counter-Strike: Bazar Offensive',
                'description' => 'Тактичний шутер. Терористи намагаються закрити пасаж, спецназ захищає знижки на шкарпетки.',
                'cover_image' => 'cs_bazar.jpg'
            ],
            [
                'title' => 'Sims: Студентський гуртожиток',
                'description' => 'Симулятор життя. Спробуй приготувати пельмені, поки плита на загальній кухні не зайнята.',
                'cover_image' => 'sims_dorm.jpg'
            ],
            [
                'title' => 'Elden Ring: Міська Рада',
                'description' => 'Найскладніша RPG року. Твоя мета — отримати одну довідку в кабінеті №5 без черги.',
                'cover_image' => 'elden_rada.jpg'
            ],
        ];

        foreach ($games as $game) {
            Game::create($game);
        }
    }
}