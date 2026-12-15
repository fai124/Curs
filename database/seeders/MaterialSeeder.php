<?php

namespace Database\Seeders;

use App\Models\Material;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $materials = [
            ['name' => 'Бетон тяжёлый М300', 'code' => 'BET-300', 'unit' => 'м³', 'description' => 'Тяжёлый бетон марки М300 по ГОСТ 26633-2015'],
            ['name' => 'Прокат арматурный А500С d12', 'code' => 'ARM-12', 'unit' => 'тонна', 'description' => 'Свариваемая арматура диаметром 12 мм по ГОСТ 34028-2016'],
            ['name' => 'Кирпич керамический облицовочный', 'code' => 'KIR-OB', 'unit' => 'шт', 'description' => 'Кирпич керамический облицовочный по ГОСТ 530-2012'],
            ['name' => 'Цемент общестроительный М500', 'code' => 'CEM-500', 'unit' => 'кг', 'description' => 'Портландцемент марки М500 по ГОСТ 31108-2020'],
            ['name' => 'Песок для строительных работ', 'code' => 'PES-BU', 'unit' => 'м³', 'description' => 'Песок строительный речной по ГОСТ 8736-2014'],
            ['name' => 'Щебень из плотных горных пород фр. 20-40', 'code' => 'SHH-40', 'unit' => 'м³', 'description' => 'Щебень гранитный фракции 20-40 мм по ГОСТ 8267-93'],
            ['name' => 'Плитка керамическая для полов', 'code' => 'PLT-KR', 'unit' => 'м²', 'description' => 'Плитка керамическая для внутренней отделки по ГОСТ 6787-2001'],
            ['name' => 'Краска масляная фасадная', 'code' => 'KR-FA', 'unit' => 'л', 'description' => 'Краска для наружных работ по ГОСТ 10503-71'],
            ['name' => 'Материалы из минеральной ваты (утеплитель)', 'code' => 'UTE-MW', 'unit' => 'м²', 'description' => 'Минераловатный утеплитель по ГОСТ 32310-2012'],
            ['name' => 'Профиль стальной листовой гнутый С8', 'code' => 'PRF-S8', 'unit' => 'м²', 'description' => 'Профилированный лист С8 для кровли по ГОСТ 24045-2016'],
            ['name' => 'Труба напорная из полиэтилена d110', 'code' => 'TR-PN110', 'unit' => 'м', 'description' => 'Труба полиэтиленовая низкого давления по ГОСТ 18599-2001'],
            ['name' => 'Лист гипсокартонный 12.5 мм', 'code' => 'GKL-12', 'unit' => 'лист', 'description' => 'Лист гипсокартона толщиной 12.5 мм по ГОСТ 6266-97'],
        ];

        foreach ($materials as $material) {
            Material::updateOrCreate(
                ['name' => $material['name']],
                [
                    'code' => $material['code'],
                    'unit' => $material['unit'],
                    'description' => $material['description'],
                ]
            );
        }
    }
}
