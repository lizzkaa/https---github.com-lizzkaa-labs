<?php
require_once __DIR__ . '/vendor/autoload.php';
// === ВЕРСИЯ: 2025-11-13-1800 ===
error_log("🚀 process.php запущен — ВЕРСИЯ 2025-11-13-1800");
session_start();
// ...
// 🔒 Защита от двойной отправки
$token = $_POST['_token'] ?? '';
if (isset($_SESSION['last_token']) && $_SESSION['last_token'] === $token) {
    // Уже обработано — просто редирект
    header("Location: index.php");
    exit();
}
$_SESSION['last_token'] = $token;

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/Volunteer.php';
require_once __DIR__ . '/ApiClient.php';

// Валидация
$name = trim($_POST['name'] ?? '');
$age = $_POST['age'] ?? '';
$direction = $_POST['direction'] ?? '';
$experience = isset($_POST['experience']);
$help_type = $_POST['help_type'] ?? '';

$errors = [];
if (empty($name)) $errors[] = "Имя не может быть пустым";
if (!is_numeric($age) || $age < 14 || $age > 100) $errors[] = "Возраст должен быть от 14 до 100";
if (!in_array($direction, ['eco', 'kids', 'elderly', 'events'])) $errors[] = "Некорректное направление";
if (!in_array($help_type, ['on-site', 'online'])) $errors[] = "Выберите вид помощи";

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header("Location: index.php");
    exit();
}

// ✅ Сохранение в БД
$volunteer = new Volunteer($pdo);
$volunteer->add($name, (int)$age, $direction, $experience, $help_type);

// После сохранения в БД
$cntAfter = $volunteer->getCount();
error_log("✅ Записей после добавления: $cntAfter");

$volunteer->add($name, (int)$age, $direction, $experience, $help_type);
error_log("✅ Добавлена заявка: $name, $age, $direction");

// ✅ === NoSQL: дублируем заявку ===
require_once __DIR__ . '/NoSqlLogger.php';

$noSqlData = [
    'name' => $name,
    'age' => (int)$age,
    'direction' => $direction,
    'experience' => $experience,
    'help_type' => $help_type,
    'created_at' => date('c'),
    '@timestamp' => date('c')  // для ES
];

$noSqlResults = NoSqlLogger::logVolunteer($noSqlData);
error_log("NoSQL results: " . json_encode($noSqlResults));

// Сохраняем в сессии для быстрого отображения (опционально)
$_SESSION['last_submission'] = [
    'name' => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
    'age' => $age,
    'direction' => match($direction) {
        'eco' => 'Экология',
        'kids' => 'Работа с детьми',
        'elderly' => 'Помощь пожилым',
        'events' => 'Организация мероприятий',
        default => $direction
    },
    'experience' => $experience ? 'Да' : 'Нет',
    'help_type' => $help_type === 'on-site' ? 'Очно' : 'Онлайн',
];

// 🔁 Cookie как и было
setcookie("last_submission", date('Y-m-d H:i:s'), time() + 3600, "/");

// 🌐 Получение + кеширование API (оставляем как есть — отлично работает)
$api = new ApiClient();
$url = 'https://data.gov.ru/opendata/7705846236-blagoorg/data-20200214T0000.json';
$cacheFile = __DIR__ . '/api_cache.json';
$cacheTtl = 300;

$useCache = false;
if (file_exists($cacheFile) && time() - filemtime($cacheFile) < $cacheTtl) {
    $cachedData = @json_decode(file_get_contents($cacheFile), true);
    if ($cachedData !== null) {
        $_SESSION['api_data'] = $cachedData;
        $useCache = true;
    }
}

if (!$useCache) {
    $apiData = $api->request($url);
    if (!isset($apiData['error']) && is_array($apiData)) {
        $apiData = array_slice($apiData, 0, 3);
    }
    file_put_contents($cacheFile, json_encode($apiData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    $_SESSION['api_data'] = $apiData;
}

header("Location: index.php");
exit();