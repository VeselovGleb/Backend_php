<!-- Задание бэкенд функции 2 -->

<?php
function validateRegistrationData($data) {
    // Массив допустимых значений came_from
    $allowed_sources = ['site', 'city', 'tv', 'others'];

    // Проверка email
    if (!isset($data['email'])) {
        return ['status' => false, 'message' => 'Email обязателен.'];
    }
    if (strpos($data['email'], '@') === false || strlen($data['email']) <= 5) {
        return ['status' => false, 'message' => 'Некорректный email.'];
    }

    // Проверка password
    if (!isset($data['password'])) {
        return ['status' => false, 'message' => 'Пароль обязателен.'];
    }
    if (!isset($data['repit_password'])) {
        return ['status' => false, 'message' => 'Подтверждение пароля обязательно.'];
    }
    if ($data['password'] !== $data['repit_password']) {
        return ['status' => false, 'message' => 'Пароли не совпадают.'];
    }
    if (strlen($data['password']) <= 8) {
        return ['status' => false, 'message' => 'Пароль должен быть длиннее 8 символов.'];
    }
    if (!preg_match('/[A-Za-z]/', $data['password']) || !preg_match('/\d/', $data['password'])) {
        return ['status' => false, 'message' => 'Пароль должен содержать буквы и цифры.'];
    }

    // Проверка phone_number (если есть)
    if (isset($data['phone_number'])) {
        if (strlen((string)$data['phone_number']) <= 5) {
            return ['status' => false, 'message' => 'Телефонный номер должен быть длиннее 5 символов.'];
        }
    }

    // Проверка name
    if (!isset($data['name'])) {
        return ['status' => false, 'message' => 'Имя обязательно.'];
    }
    if (!preg_match('/^[A-Za-zА-Яа-яЁё]+$/u', $data['name'])) {
        return ['status' => false, 'message' => 'Имя может содержать только буквы.'];
    }

    // Проверка came_from (если есть)
    if (isset($data['came_from'])) {
        if (!in_array($data['came_from'], $allowed_sources)) {
            return ['status' => false, 'message' => 'Некорректный источник came_from.'];
        }
    }

    // Проверка date_birth
    if (!isset($data['date_birth'])) {
        return ['status' => false, 'message' => 'Дата рождения обязательна.'];
    }
    $birthDate = DateTime::createFromFormat('Y-m-d', $data['date_birth']);
    if (!$birthDate) {
        return ['status' => false, 'message' => 'Некорректный формат даты рождения.'];
    }
    $today = new DateTime();
    $ageInterval = $today->diff($birthDate);
    $age = (int)$ageInterval->y;

    if ($age <= 15 || $age >= 67) {
        return ['status' => false, 'message' => 'Возраст должен быть больше 15 и меньше 67 лет.'];
    }

    // Все проверки прошли успешно
    return ['status' => true, 'message' => 'Данные успешно прошли валидацию.'];
}

// Пример использования

$data = [
    'email' => 'test@example.com',
    'password' => 'Password123',
    'repit_password' => 'Password123',
    'phone_number' => '1234567',
    'name' => 'Ivan',
    'came_from' => 'site',
    'date_birth' => '1990-05-20',
];

$result = validateRegistrationData($data);
print_r($result);

?>