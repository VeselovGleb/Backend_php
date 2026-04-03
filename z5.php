<!-- Задание бэкенд функции (1) -->

<?php
// Функции по условию
function low_quantity($x) {
    return $x - $x * 0.5; // или $x * 0.5
}

function high_quantity($x) {
    return $x * 0.5;
}

function medium_quantity($x) {
    if ($x == 10) {
        return 0;
    }
    // Можно оставить пустым или вернуть что-то по условию
    // Но по условию просто возвращаем $x, так как ничего не указано
    return $x;
}

// Основная функция, которая вызывает одну из функций в зависимости от $data
// и возвращает округленное значение
function process_data($data) {
    if ($data < 7) {
        $result = low_quantity($data);
    } elseif ($data > 40) {
        $result = high_quantity($data);
    } elseif ($data == 10) {
        $result = medium_quantity($data);
    } else {
        // Предположим, что для остальных значений возвращается просто $data
        $result = $data;
    }
    return round($result);
}

// Вторая функция, которая принимает два числа и считает количество уникальных результатов
function count_unique_results($start, $end) {
    $results = [];
    // Обходим все значения между start и end (включительно)
    for ($i = $start; $i <= $end; $i++) {
        $res = process_data($i);
        $results[$res] = true; // ключи массива уникальны
    }
    return count($results);
}

// Использование функции из задачи 2 для заданных диапазонов
$results1 = count_unique_results(1, 15);
$results2 = count_unique_results(3, 55);
$results3 = count_unique_results(9, 43);

// Вывод результатов
echo "Количество уникальных результатов для диапазона 1-15: $results1\n";
echo "Количество уникальных результатов для диапазона 3-55: $results2\n";
echo "Количество уникальных результатов для диапазона 9-43: $results3\n";

?>