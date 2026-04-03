<?php
$data = [
    'category' => [
        'one' => [
            'priority' => '3',
            'views' => [
                'user_count' => 345,
                'bot_count' => 9392
            ]
        ],
        'two' => [
            'priority' => '1',
            'views' => [
                'user_count' => 123222,
                'bot_count' => 99
            ]
        ],
        'three' => [
            'priority' => '2',
            'views' => [
                'user_count' => 23,
                'bot_count' => 1
            ]
        ],
    ]
];

// Массив для хранения всех значений bot_count и user_count
$botCounts = [];
$userCounts = [];
// Массив для сортировки по приоритету
$items = [];

// Обход всех элементов массива
foreach ($data['category'] as $key => $item) {
    // Собираем значения
    $botCounts[] = $item['views']['bot_count'];
    $userCounts[] = $item['views']['user_count'];
    // Для сортировки по приоритету
    $items[] = [
        'priority' => (int)$item['priority'],
        'views' => $item['views']
    ];
}

// 1. Максимальный bot_count
$maxBotCount = max($botCounts);
echo "Максимальный bot_count: $maxBotCount\n";

// 2. Минимальный bot_count
$minBotCount = min($botCounts);
echo "Минимальный bot_count: $minBotCount\n";

// 3. Все значения user_count и bot_count в порядке ASC по 'priority'
usort($items, function($a, $b) {
    return $a['priority'] - $b['priority'];
});

echo "Значения по порядку по приоритету:\n";
foreach ($items as $item) {
    echo "Priority: {$item['priority']}, user_count: {$item['views']['user_count']}, bot_count: {$item['views']['bot_count']}\n";
}
?>