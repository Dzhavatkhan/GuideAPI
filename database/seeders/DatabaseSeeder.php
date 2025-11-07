<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Building;
use App\Models\Activity;
use App\Models\Organization;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Создаем здания
        $building1 = Building::create([
            'address' => 'г. Москва, ул. Ленина 1, офис 3',
            'latitude' => 55.755826,
            'longitude' => 37.617300
        ]);

        $building2 = Building::create([
            'address' => 'г. Москва, ул. Блюхера 32/1',
            'latitude' => 55.761726,
            'longitude' => 37.608500
        ]);

        // Создаем дерево деятельностей
        $food = Activity::create(['name' => 'Еда', 'level' => 1]);
        $meat = Activity::create(['name' => 'Мясная продукция', 'parent_id' => $food->id, 'level' => 2]);
        $dairy = Activity::create(['name' => 'Молочная продукция', 'parent_id' => $food->id, 'level' => 2]);

        $cars = Activity::create(['name' => 'Автомобили', 'level' => 1]);
        $trucks = Activity::create(['name' => 'Грузовые', 'parent_id' => $cars->id, 'level' => 2]);
        $passenger = Activity::create(['name' => 'Легковые', 'parent_id' => $cars->id, 'level' => 2]);
        $parts = Activity::create(['name' => 'Запчасти', 'parent_id' => $passenger->id, 'level' => 3]);
        $accessories = Activity::create(['name' => 'Аксессуары', 'parent_id' => $passenger->id, 'level' => 3]);

        // Создаем организации
        $org1 = Organization::create([
            'name' => 'ООО "Рога и Копыта"',
            'building_id' => $building1->id,
            'phone_numbers' => ['2-222-222', '3-333-333']
        ]);

        $org2 = Organization::create([
            'name' => 'ИП Иванов Молочные Продукты',
            'building_id' => $building2->id,
            'phone_numbers' => ['8-923-666-13-13']
        ]);

        // Привязываем деятельности
        $org1->activities()->attach([$meat->id, $trucks->id]);
        $org2->activities()->attach([$dairy->id]);
    }
}