<?php
require_once __DIR__ . '/vendor/autoload.php';
session_start();

// 🔴 Отладка: покажем, что реально в сессии и в БД
error_log("SESSION: " . print_r($_SESSION, true));
error_log("COOKIE: " . print_r($_COOKIE, true));

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/Volunteer.php';

$volunteer = new Volunteer($pdo);
$cnt = $volunteer->getCount();
error_log("COUNT FROM DB: $cnt");

// ... остальной код
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/Volunteer.php';
require_once __DIR__ . '/UserInfo.php';

$volunteer = new Volunteer($pdo);
$all = $volunteer->getAll();
$over18 = $volunteer->getAllOver18();
$total = $volunteer->getCount();
$byDir = $volunteer->getCountByDirection();

$directionMap = [
    'eco' => 'Экология',
    'kids' => 'Работа с детьми',
    'elderly' => 'Помощь пожилым',
    'events' => 'Организация мероприятий'
];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Главная</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 800px; margin: 20px auto; padding: 0 15px; }
    .error { color: red; background: #ffecec; padding: 10px; border-radius: 4px; }
    .api-data, .stats, .data-list { background: #f9f9f9; padding: 15px; border-radius: 6px; margin: 15px 0; }
    .user-info { background: #f0f8ff; padding: 10px; border-left: 4px solid #555; margin: 15px 0; }
    .stats ul { margin: 0; padding-left: 20px; }
    button { margin: 10px 0; padding: 8px 16px; }
  </style>
</head>
<body>
  <h1>Главная страница</h1>

  <?php if(isset($_SESSION['errors'])): ?>
    <div class="error">
      <ul>
        <?php foreach($_SESSION['errors'] as $error): ?>
          <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php unset($_SESSION['errors']); ?>
  <?php endif; ?>

  <!-- 📊 Статистика -->
  <div class="stats">
    <h2>📊 Статистика</h2>
    <p>Всего заявок: <b><?= $total ?></b></p>
    <p>Из них старше 18 лет: <b><?= count($over18) ?></b></p>
    <h3>По направлениям:</h3>
    <ul>
      <?php foreach ($directionMap as $key => $label): ?>
        <li><b><?= $label ?>:</b> <?= $byDir[$key] ?? 0 ?></li>
      <?php endforeach; ?>
    </ul>
  </div>

  <!-- 📋 Последняя заявка -->
  <?php if(isset($_SESSION['last_submission'])): ?>
    <div class="data-list">
      <h2>✅ Последняя заявка</h2>
      <ul>
        <?php foreach ($_SESSION['last_submission'] as $k => $v): ?>
          <li><b><?= htmlspecialchars($k) ?>:</b> <?= htmlspecialchars($v) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <button id="refreshApiBtn">🔄 Обновить данные из API</button>
    <div id="api-result"></div>

    <script>
      document.getElementById('refreshApiBtn').addEventListener('click', async () => {
        const btn = document.getElementById('refreshApiBtn');
        btn.disabled = true;
        btn.textContent = 'Загрузка...';

        try {
          const res = await fetch('refresh_api.php');
          const data = await res.json();

          let html = '<div class="api-data"><h3>Обновлённые данные из API:</h3>';
          if (data.error) {
            html += `<p style="color:red">❌ Ошибка: ${data.error}</p>`;
          } else if (Array.isArray(data)) {
            html += `<p>Показаны первые ${data.length} благотворительных организаций:</p><ul>`;
            data.forEach(org => {
              const name = org?.Наименование || 'Без названия';
              const inn = org?.ИНН || '—';
              html += `<li><b>${name}</b> (ИНН: ${inn})</li>`;
            });
            html += '</ul>';
          }
          html += '</div>';

          document.getElementById('api-result').innerHTML = html;
        } catch (e) {
          document.getElementById('api-result').innerHTML = 
            `<p class="error">Не удалось обновить: ${e.message}</p>`;
        } finally {
          btn.disabled = false;
          btn.textContent = '🔄 Обновить данные из API';
        }
      });
    </script>

  <?php endif; ?>

  <!-- 📥 Все заявки -->
  <div class="data-list">
    <h2>📝 Все заявки (<?= count($all) ?>)</h2>
    <?php if (empty($all)): ?>
      <p>Пока нет заявок.</p>
    <?php else: ?>
      <ol>
        <?php foreach ($all as $row): ?>
          <li>
            <b><?= htmlspecialchars($row['name']) ?></b>, 
            <?= $row['age'] ?> лет, 
            <?= $directionMap[$row['direction']] ?? $row['direction'] ?>, 
            Опыт: <?= $row['experience'] ? 'Да' : 'Нет' ?>, 
            <?= $row['help_type'] === 'on-site' ? 'Очно' : 'Онлайн' ?>, 
            <i><?= date('d.m.Y H:i', strtotime($row['created_at'])) ?></i>
          </li>
        <?php endforeach; ?>
      </ol>
    <?php endif; ?>
  </div>

  <!-- 🔍 Фильтр: >18 лет -->
  <div class="data-list">
    <h2>🧑‍🎓 Волонтёры старше 18 лет (<?= count($over18) ?>)</h2>
    <?php if (empty($over18)): ?>
      <p>Нет волонтёров старше 18 лет.</p>
    <?php else: ?>
      <ul>
        <?php foreach ($over18 as $row): ?>
          <li>
            <b><?= htmlspecialchars($row['name']) ?></b> (<?= $row['age'] ?> лет), 
            <?= $directionMap[$row['direction']] ?>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>

  <!-- 🌐 API (кешированные данные) -->
  <?php if (isset($_SESSION['api_data'])): ?>
    <div class="api-data">
      <h3>🌐 Данные из API (кешированы)</h3>
      <?php
        $apiData = $_SESSION['api_data'];
        if (isset($apiData['error'])) {
            echo "<p class='error'>❌ Ошибка API: " . htmlspecialchars($apiData['error']) . "</p>";
        } elseif (is_array($apiData)) {
            echo "<p>Показаны первые " . count($apiData) . " благотворительных организаций:</p>";
            echo "<ul>";
            foreach ($apiData as $org) {
                $name = $org['Наименование'] ?? 'Без названия';
                $inn = $org['ИНН'] ?? '—';
                echo "<li><b>" . htmlspecialchars($name) . "</b> (ИНН: " . htmlspecialchars($inn) . ")</li>";
            }
            echo "</ul>";
        }
      ?>
    </div>
  <?php endif; ?>

  <!-- 👤 Информация о пользователе -->
  <div class="user-info">
    <h3>👤 Информация о посетителе</h3>
    <?php
      $info = UserInfo::getInfo();
      foreach ($info as $key => $val) {
          echo "<b>" . htmlspecialchars($key) . ":</b> " . htmlspecialchars($val) . "<br>";
      }
      if (isset($_COOKIE['last_submission'])) {
          echo "<b>Последняя отправка:</b> " . htmlspecialchars($_COOKIE['last_submission']);
      }
    ?>
  </div>

    <!-- 🌐 Прямые ссылки на NoSQL (для разработки) -->
  <div class="api-data" style="background:#fff8e1; border-left:4px solid #ffb300">
    <h3>🔗 Прямые ссылки на NoSQL-данные (для разработки)</h3>
    <ul>
      <li>
        <b>🔴 Redis</b>: 
        <a href="http://localhost:7379/KEYS/volunteer:*" target="_blank">
          http://localhost:7379/KEYS/volunteer:*
        </a>
        <small> — список ключей заявок (работает только если запущен <code>webdis</code>)</small>
      </li>
      <li>
        <b>🔍 Elasticsearch</b>: 
        <a href="http://localhost:9200/volunteers_lab2/_search?pretty" target="_blank">
          http://localhost:9200/volunteers_lab2/_search?pretty
        </a>
        <small> — поиск по всем заявкам (JSON)</small>
      </li>
      <li>
        <b>⚡ ClickHouse</b>: 
        <a href="http://localhost:8123/?query=SELECT+*+FROM+volunteers_ch" target="_blank">
          http://localhost:8123/?query=SELECT+*+FROM+volunteers_ch
        </a>
        <small> — таблица волонтёров (TSV/JSON)</small>
      </li>
    </ul>
    <p style="margin-top:10px; font-size:0.9em; color:#666">
      💡 Открываются в новой вкладке. Требуется запущенные <code>webdis</code>, <code>elasticsearch</code>, <code>clickhouse</code>.
    </p>
  </div>

  <p>
    <a href="form.php">➕ Заполнить форму</a> |
    <a href="view.php">👁️ Посмотреть все данные (из файла)</a>
  </p>
  <!-- 🌐 NoSQL-статистика -->
  <div class="stats">
   <h2>🌐 NoSQL-статистика (дубли заявок)</h2>
   <?php
   try {
       require_once __DIR__ . '/RedisExample.php';
       require_once __DIR__ . '/ElasticExample.php';
       require_once __DIR__ . '/ClickhouseExample.php';

       $redis = new RedisExample();
       $elastic = new ElasticExample();
       $click = new ClickhouseExample();

       $redisCount = $redis->countKeys();
       $esCount = $elastic->countDocs();
       $chCount = $click->countRows();

       echo "<ul>";
       echo "<li><b>Redis</b>: $redisCount записей (TTL=1ч)</li>";
       echo "<li><b>Elasticsearch</b>: $esCount записей (поиск по тексту)</li>";
       echo "<li><b>ClickHouse</b>: $chCount записей (аналитика)</li>";
       echo "</ul>";

      // Последняя из Redis
       if ($redisCount > 0) {
           $lastKey = 'volunteer:' . explode(':', $redis->client->get('KEYS/volunteer:*')->getBody()->getContents())[0]; // упрощённо
          // Точнее — сделаем отдельный скрипт, но для demo — можно пропустить
          // Или просто: 
           echo "<p><i>💡 Redis поддерживает быстрый доступ к последним заявкам по ключу</i></p>";
       }
   } catch (\Exception $e) {
       echo "<p class='error'>Не удалось загрузить NoSQL-статистику: " . htmlspecialchars($e->getMessage()) . "</p>";
   }
   ?>
  </div>
</body>
</html>