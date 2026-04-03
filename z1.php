<!-- Задание бэкенд base64 -->

<?php

// Путь к JSON файлу
$jsonFilePath = 'data.json';

// Читаем содержимое файла
$jsonContent = file_get_contents($jsonFilePath);

// Распарсиваем JSON
$dataJson = json_decode($jsonContent, true);

$data = [];

if (isset($dataJson['call'])) {
    foreach ($dataJson['call'] as $productName => $productData) {
        // Проверяем условие
        if (isset($productData['tradeble']) && $productData['tradeble'] === "true") {
            // Получаем имя изображения
            $imageName = $productData['image_name'];
            // Получаем ссылку и название
            $link = isset($productData['link']) ? $productData['link'] : '';
            $name = isset($productData['name']) ? $productData['name'] : '';

            // Обработка base64 изображения
            if (isset($productData['image']['base64'])) {
                $base64Image = $productData['image']['base64'];

                // Удаляем префикс 'data:image/jpeg;base64,'
                $base64Str = preg_replace('#^data:image/\w+;base64,#i', '', $base64Image);

                // Декодируем base64
                $imageData = base64_decode($base64Str);

                // Папка для сохранения изображений
                $folderPath = __DIR__ . "/image_folder";

                // Создаем папку, если не существует
                if (!is_dir($folderPath)) {
                    mkdir($folderPath, 0777, true);
                }

                // Полный путь файла
                $filePath = $folderPath . "/" . $imageName . ".jpeg";

                // Сохраняем изображение
                file_put_contents($filePath, $imageData);

                // Формируем результирующий массив
                $data[] = [
                    'image_name' => $imageName,
                    'link' => $link,
                    'file_path' => $filePath,
                    'name' => $name,
                ];
            }
        }
    }
}

// Выводим результат
print_r($data);
?>