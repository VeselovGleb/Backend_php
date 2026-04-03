<!-- Задание бэкенд поиск -->

<?php
$data = [
    'category1' => [
        'price' => 100,
        'name' => 'Product A'
    ],
    'category2' => [
        'price' => 200,
        'name' => 'Product B'
    ],
    'category3' => [
        'price' => 100,
        'name' => 'Product C'
    ],
    // и так далее...
];

// Функция поиска
function searchData($data, $search) {
    list($searchPrice, $searchName) = $search;

    $result = [];
    $foundIds = []; // для исключения дубликатов

    foreach ($data as $key => $item) {
        // Проверка по цене
        if ($searchPrice !== null && $item['price'] == $searchPrice) {
            if (!in_array($key, $foundIds)) {
                $result[] = $item;
                $foundIds[] = $key;
            }
            continue; // если нашли совпадение, можно пропустить остальные проверки
        }

        // Проверка по имени
        if ($searchName !== null && $item['name'] === $searchName) {
            if (!in_array($key, $foundIds)) {
                $result[] = $item;
                $foundIds[] = $key;
            }
        }
    }

    return $result;
}

// Пример вызова
$search = [100, 'Product B'];
$foundItems = searchData($data, $search);

// Вывод результатов
print_r($foundItems);
?>