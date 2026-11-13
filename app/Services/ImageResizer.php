<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Сохраняет картинку в storage/app/public/turtles,
 * приводя её к размеру карточки (720x400, обрезка по центру).
 * Работает на встроенном расширении GD — отдельные пакеты не нужны.
 */
class ImageResizer
{
    public const WIDTH = 720;
    public const HEIGHT = 400;

    /** @param string $source путь к файлу или бинарное содержимое картинки */
    public function store(string $source): string
    {
        $binary = (strlen($source) < 1024 && is_file($source)) ? file_get_contents($source) : $source;

        $src = @imagecreatefromstring($binary);
        if ($src === false) {
            throw new RuntimeException('Не удалось прочитать изображение (проверьте формат и расширение gd).');
        }

        $srcW = imagesx($src);
        $srcH = imagesy($src);

        // "cover": масштабируем так, чтобы заполнить 720x400, лишнее обрезаем по центру
        $scale = max(self::WIDTH / $srcW, self::HEIGHT / $srcH);
        $cropW = (int) round(self::WIDTH / $scale);
        $cropH = (int) round(self::HEIGHT / $scale);
        $cropX = (int) floor(($srcW - $cropW) / 2);
        $cropY = (int) floor(($srcH - $cropH) / 2);

        $dst = imagecreatetruecolor(self::WIDTH, self::HEIGHT);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255)); // белый фон для прозрачных PNG
        imagecopyresampled($dst, $src, 0, 0, $cropX, $cropY, self::WIDTH, self::HEIGHT, $cropW, $cropH);

        ob_start();
        imagejpeg($dst, null, 85);
        $jpeg = ob_get_clean();

        $path = 'turtles/' . Str::uuid() . '.jpg';
        Storage::disk('public')->put($path, $jpeg);

        return $path;
    }
}
