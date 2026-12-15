<?php

namespace Database\Seeders;

use App\Models\WorkType;
use Illuminate\Database\Seeder;

class WorkTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $workTypes = [
            ['name' => 'Земляные работы', 'description' => 'Разработка котлованов, траншей, планировка территории (ЕНиР Е2)'],
            ['name' => 'Устройство фундаментов', 'description' => 'Устройство монолитных и сборных фундаментов (ЕНиР Е4)'],
            ['name' => 'Монтаж металлических конструкций', 'description' => 'Монтаж стальных и железобетонных конструкций (ЕНиР Е5)'],
            ['name' => 'Каменные работы', 'description' => 'Кладка стен и перегородок из кирпича и блоков (ЕНиР Е3)'],
            ['name' => 'Кровельные работы', 'description' => 'Устройство кровли, монтаж покрытия и утепление (ЕНиР Е7)'],
            ['name' => 'Устройство монолитных железобетонных конструкций', 'description' => 'Армирование, опалубка, бетонирование (ЕНиР Е4)'],
            ['name' => 'Отделочные работы', 'description' => 'Внутренняя и наружная отделка зданий (ЕНиР Е8)'],
            ['name' => 'Сооружение систем теплоснабжения, водоснабжения, газоснабжения и канализации', 'description' => 'Монтаж инженерных сетей (ЕНиР Е9)'],
            ['name' => 'Благоустройство территорий', 'description' => 'Устройство дорожек, озеленение, малые формы (СП 82.13330.2016)'],
        ];

        foreach ($workTypes as $workType) {
            WorkType::updateOrCreate(
                ['name' => $workType['name']],
                ['description' => $workType['description']]
            );
        }
    }
}
