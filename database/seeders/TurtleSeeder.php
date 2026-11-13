<?php

namespace Database\Seeders;

use App\Models\Turtle;
use App\Services\ImageResizer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Throwable;

class TurtleSeeder extends Seeder
{
    public function run(ImageResizer $resizer): void
    {
        // Чтобы повторный запуск сидера не плодил дубликаты
        Turtle::withTrashed()->forceDelete();

        // Даты описания приблизительные (указан год, поставлено 1 января)
        $items = [
            [
                'title' => 'Каймановая черепаха',
                'latin_name' => 'Chelydra serpentina',
                'type' => 'Скрытошейная',
                'short_description' => 'Крупная черепаха с массивной головой и длинным хвостом.',
                'full_description' => 'Каймановая черепаха обитает в пресных водоёмах Северной Америки. Отличается агрессивным характером и способностью вытягивать шею.',
                'size' => 'панцирь до 45 см, вес обычно 10–20 кг',
                'habitat' => 'восток Северной Америки (Канада, США)',
                'diet' => 'всеядная: рыба, амфибии, водные растения, падаль',
                'lifespan' => 'около 30–40 лет',
                'discovered_at' => '1758-01-01',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/a/a6/Common_Snapping_Turtle_1994.jpg',
            ],
            [
                'title' => 'Мексиканские черепахи',
                'latin_name' => 'Dermatemydidae',
                'type' => 'Скрытошейная',
                'short_description' => 'Крупный пластрон, соединённый с карапаксом.',
                'full_description' => 'Мексиканские черепахи обладают крупным пластроном, соединённым с карапаксом широкой перемычкой.',
                'size' => 'панцирь до 65 см, вес до 20 кг',
                'habitat' => 'Мексика, Белиз, Гватемала',
                'diet' => 'в основном растительное: листья и плоды',
                'lifespan' => 'точно не известна, предположительно несколько десятилетий',
                'discovered_at' => '1870-01-01',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c5/Dermatemydidae_fossil.JPG/960px-Dermatemydidae_fossil.JPG',
            ],
            [
                'title' => 'Морские черепахи',
                'latin_name' => 'Cheloniidae',
                'type' => 'Скрытошейная (морская)',
                'short_description' => 'Плоский обтекаемый панцирь и развитые ласты.',
                'full_description' => 'Внешний облик морских черепах характеризуется плоским обтекаемым панцирем и развитыми передними ластами.',
                'size' => 'панцирь 60–120 см, вес от 30 до 200 кг (зависит от вида)',
                'habitat' => 'тёплые моря всех океанов',
                'diet' => 'водоросли, морская трава, медузы, моллюски (зависит от вида)',
                'lifespan' => 'до 70 лет и более',
                'discovered_at' => '1811-01-01',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/7/73/Cheloniidae2005.jpg',
            ],
            [
                'title' => 'Иловые черепахи',
                'latin_name' => 'Kinosternidae',
                'type' => 'Скрытошейная',
                'short_description' => 'Рёбровидные выросты шейной пластинки карапакса.',
                'full_description' => 'Иловые черепахи близки к каймановым. Отличие — рёбровидные выросты шейной пластинки карапакса.',
                'size' => 'небольшие: панцирь обычно 10–20 см',
                'habitat' => 'Северная и Центральная Америка, север Южной Америки',
                'diet' => 'черви, моллюски, насекомые, водные растения',
                'lifespan' => 'около 20–30 лет и больше',
                'discovered_at' => '1857-01-01',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/3/3b/Kinosternon_cruentatum.jpg/960px-Kinosternon_cruentatum.jpg',
            ],
            [
                'title' => 'Кожистые черепахи',
                'latin_name' => 'Dermochelyidae',
                'type' => 'Скрытошейная (морская)',
                'short_description' => 'Панцирь не связан со скелетом.',
                'full_description' => 'Панцирь кожистых черепах не связан со скелетом и состоит из костных пластинок.',
                'size' => 'длина до 2 м, вес 250–700 кг',
                'habitat' => 'все океаны, заплывает даже в холодные воды',
                'diet' => 'почти только медузы',
                'lifespan' => 'точно не известна, оценивают в несколько десятилетий',
                'discovered_at' => '1843-01-01',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/f/fc/Leatherback_sea_turtle_Tinglar%2C_USVI_%285839996547%29.jpg/960px-Leatherback_sea_turtle_Tinglar%2C_USVI_%285839996547%29.jpg',
            ],
        ];

        foreach ($items as $index => $item) {
            $imageUrl = $item['image_url'];
            unset($item['image_url']);

            // 1) локальный файл database/images/1.jpg ... 5.jpg (порядок как в списке выше)
            // 2) если файла нет — пробуем скачать (Wikimedia может отвечать 429, тогда картинки не будет)
            $item['image_path'] = $this->fromLocalFile($index + 1, $resizer)
                ?? $this->download($imageUrl, $resizer);

            Turtle::create($item);
        }
    }

    /** Ищет database/images/{номер}.jpg|jpeg|png|webp */
    private function fromLocalFile(int $number, ImageResizer $resizer): ?string
    {
        foreach (glob(database_path("images/{$number}.*")) ?: [] as $file) {
            try {
                return $resizer->store($file);
            } catch (Throwable $e) {
                $this->command?->warn("Не удалось обработать {$file}: {$e->getMessage()}");
            }
        }

        return null;
    }

    /** Скачивает картинку, меняет размер и кладёт в storage. При ошибке возвращает null. */
    private function download(string $url, ImageResizer $resizer): ?string
    {
        try {
            sleep(2); // не частим, чтобы не получить 429
            $response = Http::withUserAgent('TurtlesLab/1.0 (student lab project; contact: student@example.com)')
                ->withoutVerifying() // на Windows у PHP часто нет списка сертификатов
                ->timeout(20)
                ->get($url);

            if ($response->successful()) {
                return $resizer->store($response->body());
            }

            $this->command?->warn("Не удалось скачать {$url} (HTTP {$response->status()}). Загрузите картинку через форму редактирования.");
        } catch (Throwable $e) {
            $this->command?->warn("Не удалось обработать {$url}: {$e->getMessage()}");
        }

        return null;
    }
}
