<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Все данные</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 700px; margin: 30px auto; }
        ul { list-style-type: none; padding: 0; }
        li { background: #f5f5f5; margin: 5px 0; padding: 10px; border-left: 4px solid #007acc; }
    </style>
</head>
<body>
    <h2>Все сохранённые заявки:</h2>
    <ul>
        <?php
        $file = __DIR__ . "/data.txt";
        if(file_exists($file)){
            $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            if (empty($lines)) {
                echo "<li>Данных нет</li>";
            } else {
                foreach($lines as $line){
                    $parts = explode(";", $line);
                    if (count($parts) >= 5) {
                        [$name, $age, $direction, $experience, $help_type] = $parts;
                        echo "<li><b>$name</b>, $age лет<br>Направление: $direction<br>Опыт: $experience<br>Вид помощи: $help_type</li>";
                    }
                }
            }
        } else {
            echo "<li>Файл данных ещё не создан</li>";
        }
        ?>
    </ul>
    <p><a href="index.php">На главную</a></p>
</body>
</html>