<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\City;
use App\Models\Ad;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Создаем пользователя
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'email_verified_at' => now(),
        ]);

        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => '12345678',
            'is_admin' => true,
        ]);

        // Создаем города МАССОВО (без фабрики)
        $citiesData = [
            ['Москва', 'moscow'],
            ['Санкт-Петербург', 'saint-petersburg'],
            ['Новосибирск', 'novosibirsk'],
            ['Екатеринбург', 'ekaterinburg'],
            ['Казань', 'kazan'],
            ['Курган', 'kurgan'],
            ['Челябинск', 'chelyabinsk'],
            ['Самара', 'samara'],
            ['Ростов-на-Дону', 'rostov-on-don'],
            ['Нижний Новгород', 'n-novgorod'],
        ];

        $cities = [];
        foreach ($citiesData as $data) {
            $cities[] = City::create([
                'name' => $data[0],
                'slug' => $data[1],
            ]);
        }

        // Создаем категории
        $categoriesData = [
            ['Автомобили', 'auto'],
            ['Недвижимость', 'realty'],
            ['Электроника', 'electronics'],
            ['Работа', 'jobs'],
            ['Услуги', 'services'],
            ['Квартиры', 'apartments', 2], // parent_id = 2 (Недвижимость)
            ['Дома', 'houses', 2],
            ['Телефоны', 'phones', 3], // parent_id = 3 (Электроника)
            ['Ноутбуки', 'laptops', 3],
        ];

        $categories = [];
        foreach ($categoriesData as $data) {
            $categories[] = Category::create([
                'name' => $data[0],
                'slug' => $data[1],
                'parent_id' => isset($data[2]) ? $data[2] : null,
            ]);
        }

        // Создаем объявления
        $adsData = [
            [
                'title' => 'iPhone 15 Pro Max 256GB Titan Gray Новый',
                'discription' => 'В отличном состоянии, полный комплект, гарантия 1 год.',
                'price' => 89990.00,
                'condition' => 'new',
                'is_active' => true,
                'category_id' => 8, // Телефоны
                'city_id' => $cities[0]->id, // Москва
            ],
            [
                'title' => 'Продаю 2-комнатную квартиру 65м²',
                'discription' => 'Удачное расположение, свежий ремонт, рядом метро.',
                'price' => 4500000.00,
                'condition' => 'used',
                'is_active' => true,
                'category_id' => 6, // Квартиры
                'city_id' => $cities[0]->id,
            ],
            [
                'title' => 'Toyota Camry 2020 2.5 AT Premium',
                'discription' => 'Пробег 45 000 км, один владелец, сервисная книжка.',
                'price' => 2450000.00,
                'condition' => 'used',
                'is_active' => true,
                'category_id' => 1, // Автомобили
                'city_id' => $cities[1]->id, // СПб
            ],
            [
                'title' => 'MacBook Pro 14 M2 Pro 16/512',
                'discription' => 'В гарантии, полный комплект, состояние идеальное.',
                'price' => 169990.00,
                'condition' => 'new',
                'is_active' => true,
                'category_id' => 9, // Ноутбуки
                'city_id' => $cities[0]->id,
            ],
            [
                'title' => 'Сдам 1к квартиру посуточно',
                'discription' => 'Рядом метро, вся мебель, чистая. WiFi, стиралка.',
                'price' => 2000.00,
                'condition' => 'used',
                'is_active' => true,
                'category_id' => 6, // Квартиры
                'city_id' => $cities[5]->id, // Курган
            ],
        ];

        foreach ($adsData as $data) {
            Ad::create(array_merge($data, [
                'user_id' => $user->id,
            ]));
        }

        // Дополнительные объявления
        for ($i = 0; $i < 50; $i++) {
            Ad::create([
                'user_id' => $user->id,
                'title' => 'Объявление #' . ($i + 1),
                'discription' => 'Тестовое объявление для демонстрации.',
                'price' => rand(1000, 5000000) / 100,
                'condition' => ['new', 'used'][rand(0, 1)],
                'is_active' => true,
                'category_id' => $categories[rand(0, count($categories) - 1)]->id,
                'city_id' => $cities[rand(0, count($cities) - 1)]->id ?? null,
            ]);
        }
    }
}
