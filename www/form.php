<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Заявка в волонтёры</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 600px; margin: 30px auto; }
    label { display: block; margin: 12px 0 6px; }
    input, select, button { padding: 8px; width: 100%; box-sizing: border-box; }
    .checkbox, .radio-group { margin: 10px 0; }
    .radio-group label { display: inline-block; margin-right: 20px; }
  </style>
</head>
<body>
  <h1>Заявка в волонтёры</h1>
  <form id="volunteerForm" action="process.php" method="POST">
    <input type="hidden" name="_token" value="<?= uniqid('', true) ?>">
    <label>Имя:</label>
    <input type="text" name="name" required>
    <label>Возраст:</label>
    <input type="number" name="age" min="14" max="100" required>
    <label>Направление:</label>
    <select name="direction" required>
      <option value="">- Выберите -</option>
      <option value="eco">Экология</option>
      <option value="kids">Работа с детьми</option>
      <option value="elderly">Помощь пожилым</option>
      <option value="events">Организация мероприятий</option>
    </select>
    <div class="checkbox">
      <input type="checkbox" id="experience" name="experience" value="yes">
      <label for="experience">Есть опыт волонтёрства</label>
    </div>
    <div class="radio-group">
      <label><input type="radio" name="help_type" value="on-site" required> Очно</label>
      <label><input type="radio" name="help_type" value="online" required> Онлайн</label>
    </div>
    <button type="submit">Отправить заявку</button>
  </form>

  <script>
    document.getElementById("volunteerForm").addEventListener("submit", function(e){
        e.preventDefault(); // 🔑 Отменяем стандартную отправку

        // Собираем данные
        const name = document.querySelector("[name='name']").value;
        const age = document.querySelector("[name='age']").value;
        const direction = document.querySelector("[name='direction']").value;
        const experience = document.querySelector("[name='experience']").checked ? "Да" : "Нет";
        const helpTypeEl = document.querySelector("[name='help_type']:checked");
        const helpType = helpTypeEl ? (helpTypeEl.value === "on-site" ? "Очно" : "Онлайн") : "не указано";

        let directionText = "";
        switch(direction) {
            case "eco": directionText = "Экология"; break;
            case "kids": directionText = "Работа с детьми"; break;
            case "elderly": directionText = "Помощь пожилым"; break;
            case "events": directionText = "Организация мероприятий"; break;
            default: directionText = "не указано";
        }

        const message = `Вы ввели:\n` +
            `Имя: ${name}\n` +
            `Возраст: ${age}\n` +
            `Направление: ${directionText}\n` +
            `Опыт: ${experience}\n` +
            `Вид помощи: ${helpType}`;

        // Единственный confirm — до блокировки кнопки
        if (!confirm(message + "\n\nОтправить заявку?")) {
            return; // выход, если "Отмена"
        }

        // Блокируем кнопку — уже точно отправляем
        const btn = this.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.textContent = 'Отправка...';

        // Отправляем форму
        this.submit();
    });
  </script>
</body>
</html>